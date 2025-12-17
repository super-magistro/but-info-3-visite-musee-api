<?php

namespace App\Command;

use App\Entity\Anecdote;
use App\Entity\Balise;
use App\Entity\Decoupe;
use App\Entity\Oeuvre;
use App\Entity\ParcoursClassique;
use App\Entity\ParcoursClassiqueEtape;
use App\Entity\Publication;
use App\Entity\Salle;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:import-json',
    description: 'Imports legacy JSON data into MariaDB',
)]
class ImportJsonCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private string                 $projectDir
    )
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('filename', InputArgument::REQUIRED, 'JSON file name')
            ->addArgument('slug', InputArgument::REQUIRED, 'Museum slug (unique identifier)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $filename = $input->getArgument('filename');
        $slug = $input->getArgument('slug');

        // 1. read json
        $jsonPath = $this->projectDir . '/' . $filename;
        if (!file_exists($jsonPath)) {
            if (!file_exists($jsonPath)) {
                $io->error("File $filename not found at project root!");
                return Command::FAILURE;
            }
        }

        $data = json_decode(file_get_contents($jsonPath), true);

        $decoupeMap = [];
        $salleMap = [];
        $oeuvreMap = [];

        $io->section("Configuring Museum: $slug");

        $pubRepo = $this->em->getRepository(Publication::class);
        $pub = $pubRepo->findOneBy(['slug' => $slug]);

        if (!$pub) {
            $io->text("Creating new museum with slug: " . $slug);
            $pub = new Publication();
            $pub->setSlug($slug);
            $pub->setLegacyId((string)$data['id']);
        } else {
            $io->text("Updating existing museum for slug: " . $slug);
            $pub->setLegacyId((string)$data['id']);
        }

        $pub->setVersion($data['version']);
        $pub->setIntitule($data['intitule']);
        $pub->setCreateur($data['createur']);

        try {
            $dateStr = $data['dateCreation']['date'];
            $tz = $data['dateCreation']['timezone'];
            $pub->setDateCreation(new \DateTimeImmutable($dateStr, new \DateTimeZone($tz)));
        } catch (\Exception $e) {
            $pub->setDateCreation(new \DateTimeImmutable());
        }

        $pub->setMetadonnees($data['metadonnees']);

        if (isset($data['contenu']['Fr']['parcoursMoment'])) {
            $pub->setParcoursMoment((string)$data['contenu']['Fr']['parcoursMoment']);
        }

        $this->em->persist($pub);
        $this->em->flush();

        // 2. IMPORT DECOUPES
        $io->section('Importing Decoupes');
        foreach ($data['contenu']['decoupes'] as $dItem) {
            $decoupe = new Decoupe();
            $decoupe->setPublication($pub);
            $decoupe->setLegacyId($dItem['id']);
            $decoupe->setNom($dItem['nom']);
            $decoupe->setNiveau($dItem['niveau']);
            $decoupe->setDefaut($dItem['defaut']);
            $decoupe->setCarte($dItem['carte'] ?? []);

            $this->em->persist($decoupe);
            $decoupeMap[$dItem['id']] = $decoupe;
        }
        $this->em->flush();

        // 3. IMPORT SALLES
        $io->section('Importing Salles');
        foreach ($data['contenu']['salles'] as $sItem) {
            $salle = new Salle();
            $salle->setPublication($pub);
            $salle->setLegacyId($sItem['id']);
            $salle->setNom($sItem['nom']);

            if (isset($decoupeMap[$sItem['decoupe']])) {
                $salle->setDecoupe($decoupeMap[$sItem['decoupe']]);
            }

            $this->em->persist($salle);
            $salleMap[$sItem['id']] = $salle;
        }
        $this->em->flush();

        // 4. IMPORT OEUVRES & ANECDOTES
        $io->section('Importing Oeuvres');
        foreach ($data['contenu']['Fr']['oeuvres'] as $oItem) {
            $oeuvre = new Oeuvre();
            $oeuvre->setPublication($pub);
            $oeuvre->setLegacyId($oItem['id']);
            $oeuvre->setNom($oItem['nom']);
            $oeuvre->setDescription($oItem['description']);
            $oeuvre->setDate($oItem['date']);
            $oeuvre->setLocalisation($oItem['localisation']);
            $oeuvre->setAuteur($oItem['auteur']);
            $oeuvre->setUrlQrCode($oItem['urlQrCode']);
            $oeuvre->setCoordonnees($oItem['coordonnees'] ?? []);

            $imagesData = [];
            if (isset($oItem['imageOeuvre'])) {
                $imagesData['imageOeuvre'] = $oItem['imageOeuvre'];
            }
            if (isset($oItem['imageLocalisation'])) {
                $imagesData['imageLocalisation'] = $oItem['imageLocalisation'];
            }
            $oeuvre->setImages($imagesData);

            // Handle "immanquables"
            foreach ($data['contenu']['immanquables'] as $imm) {
                if ($imm['idOeuvre'] === $oItem['id']) {
                    $oeuvre->setPositionImmanquable((int)$imm['position']);
                    break;
                }
            }

            if (isset($salleMap[$oItem['salle']])) {
                $oeuvre->setSalle($salleMap[$oItem['salle']]);
            }

            $this->em->persist($oeuvre);

            // Anecdotes
            if (!empty($oItem['anecdotesHorsParcours'])) {
                $ordre = 0;
                foreach ($oItem['anecdotesHorsParcours'] as $anecItem) {
                    $anecdote = new Anecdote();
                    $anecdote->setLegacyId((string)$anecItem['id']);
                    $anecdote->setTitre($anecItem['titre']);
                    $anecdote->setItemsContenu($anecItem['itemsContenu']);
                    $anecdote->setOrdre($ordre++);
                    $anecdote->setOeuvre($oeuvre);
                    $this->em->persist($anecdote);
                }
            }

            $oeuvreMap[(string)$oItem['id']] = $oeuvre;
        }
        $this->em->flush();

        // 5. IMPORT BALISES
        $io->section('Importing Balises');
        foreach ($data['contenu']['balises'] as $bItem) {
            $balise = new Balise();
            $balise->setPublication($pub);
            $balise->setLegacyId($bItem['id']);
            $balise->setMinor($bItem['minor']);
            $balise->setMajor($bItem['major']);
            $balise->setLatUser($bItem['lat_user']);
            $balise->setLongUser($bItem['long_user']);

            if (isset($salleMap[$bItem['salle_id']])) {
                $balise->setSalle($salleMap[$bItem['salle_id']]);
            }

            if (!empty($bItem['oeuvres_id'])) {
                foreach ($bItem['oeuvres_id'] as $oId) {
                    $strId = (string)$oId;
                    if (isset($oeuvreMap[$strId])) {
                        $balise->addOeuvre($oeuvreMap[$strId]);
                    }
                }
            }
            $this->em->persist($balise);
        }
        $this->em->flush();

        // 6. IMPORT PARCOURS
        $io->section('Importing Parcours');
        if (isset($data['contenu']['Fr']['parcours'])) {
            foreach ($data['contenu']['Fr']['parcours'] as $pItem) {
                $parcours = new ParcoursClassique();
                $parcours->setPublication($pub);
                $parcours->setLegacyId($pItem['id']);
                $parcours->setTitre($pItem['titre']);
                $parcours->setDescription($pItem['description']);
                $parcours->setDescriptionCourte($pItem['descriptionCourte']);
                $parcours->setDuree($pItem['duree']);
                $parcours->setParcoursSuggere($pItem['parcoursSuggere']);
                $parcours->setImagePrincipale($pItem['imagePrincipale']);

                $this->em->persist($parcours);

                if (!empty($pItem['oeuvres'])) {
                    foreach ($pItem['oeuvres'] as $etapeItem) {
                        $etape = new ParcoursClassiqueEtape();
                        $etape->setPosition($etapeItem['position']);
                        $etape->setPersonnalisation($etapeItem['personalisation'] ?? []);

                        if (isset($oeuvreMap[$etapeItem['id']])) {
                            $etape->setOeuvre($oeuvreMap[$etapeItem['id']]);
                        }

                        $etape->setParcours($parcours);
                        $this->em->persist($etape);
                    }
                }
            }
        }
        $this->em->flush();

        $io->success("Import of $filename for Museum '$slug' completed successfully!");
        return Command::SUCCESS;
    }
}