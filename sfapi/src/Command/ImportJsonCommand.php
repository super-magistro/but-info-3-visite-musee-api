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

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // 1. Read JSON file
        $jsonPath = $this->projectDir . '/museum-de-la-rochelle.json'; // Ensure the file is at the project root
        if (!file_exists($jsonPath)) {
            $io->error("File museum-de-la-rochelle.json not found at project root!");
            return Command::FAILURE;
        }

        $data = json_decode(file_get_contents($jsonPath), true);

        // Maps to retrieve objects by their legacyId later (for relationships)
        $decoupeMap = [];
        $salleMap = [];
        $oeuvreMap = [];

        // 1. IMPORT PUBLICATION
        $io->section('Importing Publication (Config)');

        // Check if one already exists to avoid duplicates on re-run
        $pubRepo = $this->em->getRepository(Publication::class);
        if (!$pubRepo->findOneBy([])) {
            $pub = new Publication();
            $pub->setLegacyId((string)$data['id']);
            $pub->setVersion($data['version']);
            $pub->setIntitule($data['intitule']);
            $pub->setCreateur($data['createur']);

            // Date conversion
            try {
                $dateStr = $data['dateCreation']['date'];
                $pub->setDateCreation(new \DateTimeImmutable($dateStr));
            } catch (\Exception $e) {
                // Fallback if date format is invalid
                $pub->setDateCreation(new \DateTimeImmutable());
            }

            $pub->setMetadonnees($data['metadonnees']);
            $this->em->persist($pub);
        }

        // 2. IMPORT DECOUPES (FLOORS)
        $io->section('Importing Decoupes');
        foreach ($data['contenu']['decoupes'] as $dItem) {
            $decoupe = new Decoupe();
            $decoupe->setLegacyId($dItem['id']);
            $decoupe->setNom($dItem['nom']);
            $decoupe->setNiveau($dItem['niveau']);
            $decoupe->setDefaut($dItem['defaut']);
            $decoupe->setCarte($dItem['carte'] ?? []);

            $this->em->persist($decoupe);

            // Store in map for later use
            $decoupeMap[$dItem['id']] = $decoupe;
        }
        $this->em->flush();

        // 3. IMPORT SALLES (ROOMS)
        $io->section('Importing Salles');
        foreach ($data['contenu']['salles'] as $sItem) {
            $salle = new Salle();
            $salle->setLegacyId($sItem['id']);
            $salle->setNom($sItem['nom']);

            // Link with the Decoupe via legacyId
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
            $oeuvre->setLegacyId($oItem['id']);
            $oeuvre->setNom($oItem['nom']);
            $oeuvre->setDescription($oItem['description']);
            $oeuvre->setDate($oItem['date']);
            $oeuvre->setLocalisation($oItem['localisation']);
            $oeuvre->setAuteur($oItem['auteur']);
            $oeuvre->setUrlQrCode($oItem['urlQrCode']);
            $oeuvre->setCoordonnees($oItem['coordonnees'] ?? []);
            $oeuvre->setImages($oItem['imageOeuvre'] ?? []);

            // Handle "immanquables" (highlights): check if ID matches the list in JSON
            foreach ($data['contenu']['immanquables'] as $imm) {
                if ($imm['idOeuvre'] === $oItem['id']) {
                    $oeuvre->setPositionImmanquable((int)$imm['position']);
                    break;
                }
            }

            // Link to Salle
            if (isset($salleMap[$oItem['salle']])) {
                $oeuvre->setSalle($salleMap[$oItem['salle']]);
            }

            $this->em->persist($oeuvre);

            // Handle Anecdotes (Directly linked to the oeuvre)
            if (!empty($oItem['anecdotesHorsParcours'])) {
                $ordre = 0;
                foreach ($oItem['anecdotesHorsParcours'] as $anecItem) {
                    $anecdote = new Anecdote();
                    $anecdote->setLegacyId((string)$anecItem['id']);
                    $anecdote->setTitre($anecItem['titre']);
                    // We store the raw JSON structure for itemsContenu
                    $anecdote->setItemsContenu($anecItem['itemsContenu']);
                    $anecdote->setOrdre($ordre++);
                    $anecdote->setOeuvre($oeuvre);
                    $this->em->persist($anecdote);
                }
            }

            $oeuvreMap[$oItem['id']] = $oeuvre;
        }
        $this->em->flush();

        // 5. IMPORT BALISES (BEACONS)
        $io->section('Importing Balises');
        foreach ($data['contenu']['balises'] as $bItem) {
            $balise = new Balise();
            $balise->setLegacyId($bItem['id']);
            $balise->setMinor($bItem['minor']);
            $balise->setMajor($bItem['major']);
            $balise->setLatUser($bItem['lat_user']);
            $balise->setLongUser($bItem['long_user']);

            if (isset($salleMap[$bItem['salle_id']])) {
                $balise->setSalle($salleMap[$bItem['salle_id']]);
            }

            // Link to Oeuvres
            if (!empty($bItem['oeuvres_id'])) {
                foreach ($bItem['oeuvres_id'] as $oId) {
                    // Caution: in the JSON balises, oeuvre IDs are sometimes integers
                    $strId = (string)$oId;
                    if (isset($oeuvreMap[$strId])) {
                        $balise->addOeuvre($oeuvreMap[$strId]);
                    }
                }
            }
            $this->em->persist($balise);
        }
        $this->em->flush();

        // 6. IMPORT PARCOURS (TOURS)
        $io->section('Importing Parcours');
        if (isset($data['contenu']['Fr']['parcours'])) {
            foreach ($data['contenu']['Fr']['parcours'] as $pItem) {
                $parcours = new ParcoursClassique();
                $parcours->setLegacyId($pItem['id']);
                $parcours->setTitre($pItem['titre']);
                $parcours->setDescription($pItem['description']);
                $parcours->setDescriptionCourte($pItem['descriptionCourte']);
                $parcours->setDuree($pItem['duree']);
                $parcours->setParcoursSuggere($pItem['parcoursSuggere']);
                $parcours->setImagePrincipale($pItem['imagePrincipale']);

                $this->em->persist($parcours);

                // Import Parcours Steps
                if (!empty($pItem['oeuvres'])) {
                    foreach ($pItem['oeuvres'] as $etapeItem) {
                        $etape = new ParcoursClassiqueEtape();
                        $etape->setPosition($etapeItem['position']);
                        // "personnalisation" is stored as JSON array
                        $etape->setPersonnalisation($etapeItem['personalisation'] ?? null);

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

        $io->success('Full Import completed successfully! Database is synchronized.');
        return Command::SUCCESS;
    }
}