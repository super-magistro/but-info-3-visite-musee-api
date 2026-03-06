<?php

namespace App\Service;

use App\Entity\Anecdote;
use App\Entity\Balise;
use App\Entity\Decoupe;
use App\Entity\Indice;
use App\Entity\Oeuvre;
use App\Entity\ParcoursClassique;
use App\Entity\ParcoursClassiqueEtape;
use App\Entity\Publication;
use App\Entity\Quiz;
use App\Entity\Reponse;
use App\Entity\Salle;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Exception;

class JsonImportService
{

    public function __construct(
        private EntityManagerInterface $em,
        private JsonExportService $jsonExportService
    ) {
    }

    public function copyFromLegacyId(array $data, string $slug, int $sourceLegacyId): void
    {
        $sourcePublication = $this->em->getRepository(Publication::class)->findOneBy(['legacyId' => $sourceLegacyId]);

        if (!$sourcePublication) {
            throw new Exception("Source publication with legacyId '$sourceLegacyId' not found.");
        }

        $publicationJson = $this->jsonExportService->getFullJson($sourcePublication->getSlug());

        if (isset($publicationJson['error'])) {
            throw new Exception($publicationJson['error']);
        }

        if (isset($publicationJson['contenu']['Fr']['parcoursScenarise'])) {
            unset($publicationJson['contenu']['Fr']['parcoursScenarise']);
        }


        if (isset($data['parcoursScenarise'])) {
            $publicationJson['contenu']['Fr']['parcoursScenarise'] = $data['parcoursScenarise'];
            $this->importFullJson($publicationJson, $slug);
        }
    }

    /**
     * @param array $data Le tableau associatif issu du json_decode
     * @param string $slug Le slug de la publication cible
     */
    public function importFullJson(array $data, string $slug): void
    {
        $decoupeMap = [];
        $salleMap = [];
        $oeuvreMap = [];

        $pubRepo = $this->em->getRepository(Publication::class);
        $pub = $pubRepo->findOneBy(['slug' => $slug]);

        if (!$pub) {
            $pub = new Publication();
            $pub->setSlug($slug);
        }
        $pub->setLegacyId((string)$data['id']);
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
        $decoupeRepo = $this->em->getRepository(Decoupe::class);

        foreach ($data['contenu']['decoupes'] as $dItem) {
            // searches if already exists for this publication
            $decoupe = $decoupeRepo->findOneBy([
                'legacyId' => (string)$dItem['id'],
                'publication' => $pub
            ]);

            if (!$decoupe) {
                $decoupe = new Decoupe();
                $decoupe->setLegacyId((string)$dItem['id']);
                $decoupe->setPublication($pub);
            }

            $decoupe->setNom($dItem['nom']);
            $decoupe->setNiveau($dItem['niveau']);
            $decoupe->setDefaut($dItem['defaut']);
            $decoupe->setCarte($dItem['carte'] ?? []);

            $this->em->persist($decoupe);
            $decoupeMap[(string)$dItem['id']] = $decoupe;
        }
        $this->em->flush();

        // 3. IMPORT SALLES
        $salleRepo = $this->em->getRepository(Salle::class);

        foreach ($data['contenu']['salles'] as $sItem) {
            $salle = $salleRepo->findOneBy([
                'legacyId' => (string)$sItem['id'],
                'publication' => $pub
            ]);

            if (!$salle) {
                $salle = new Salle();
                $salle->setLegacyId((string)$sItem['id']);
                $salle->setPublication($pub);
            }

            $salle->setNom($sItem['nom']);

            if (isset($decoupeMap[(string)$sItem['decoupe']])) {
                $salle->setDecoupe($decoupeMap[(string)$sItem['decoupe']]);
            }

            $this->em->persist($salle);
            $salleMap[(string)$sItem['id']] = $salle;
        }
        $this->em->flush();

        // 4. IMPORT OEUVRES & ANECDOTES
        $oeuvreRepo = $this->em->getRepository(Oeuvre::class);
        $anecdoteRepo = $this->em->getRepository(Anecdote::class);

        foreach ($data['contenu']['Fr']['oeuvres'] as $oItem) {
            $oeuvre = $oeuvreRepo->findOneBy([
                'legacyId' => (string)$oItem['id'],
                'publication' => $pub
            ]);

            if (!$oeuvre) {
                $oeuvre = new Oeuvre();
                $oeuvre->setLegacyId((string)$oItem['id']);
                $oeuvre->setPublication($pub);
            }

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
            $oeuvre->setPositionImmanquable(null); // Reset
            foreach ($data['contenu']['immanquables'] as $imm) {
                if ($imm['idOeuvre'] === $oItem['id']) {
                    $oeuvre->setPositionImmanquable((int)$imm['position']);
                    break;
                }
            }

            if (isset($salleMap[(string)$oItem['salle']])) {
                $oeuvre->setSalle($salleMap[(string)$oItem['salle']]);
            }

            $this->em->persist($oeuvre);
            $oeuvreMap[(string)$oItem['id']] = $oeuvre;

            // --- Anecdotes ---
            // Deletes anecdotes and recreates them because order may have changed
            foreach ($oeuvre->getAnecdotes() as $oldAnec) {
                $this->em->remove($oldAnec);
            }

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
        }
        $this->em->flush();

        // 5. IMPORT BALISES
        $baliseRepo = $this->em->getRepository(Balise::class);

        foreach ($data['contenu']['balises'] as $bItem) {
            $balise = $baliseRepo->findOneBy([
                'legacyId' => (string)$bItem['id'],
                'publication' => $pub
            ]);

            if (!$balise) {
                $balise = new Balise();
                $balise->setLegacyId((string)$bItem['id']);
                $balise->setPublication($pub);
            }

            $balise->setMinor($bItem['minor']);
            $balise->setMajor($bItem['major']);
            $balise->setLatUser($bItem['lat_user']);
            $balise->setLongUser($bItem['long_user']);

            if (isset($salleMap[(string)$bItem['salle_id']])) {
                $balise->setSalle($salleMap[(string)$bItem['salle_id']]);
            }

            foreach ($balise->getOeuvres() as $oldO) {
                $balise->removeOeuvre($oldO);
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

        // 6. IMPORT PARCOURS (CLASSIQUES ET SCENARISES)
        $parcoursRepo = $this->em->getRepository(ParcoursClassique::class);

        // On définit les clés à parcourir dans le JSON
        $typesParcours = ['parcours', 'parcoursScenarise'];

        foreach ($typesParcours as $typeKey) {
            if (isset($data['contenu']['Fr'][$typeKey])) {
                foreach ($data['contenu']['Fr'][$typeKey] as $pItem) {
                    $parcours = $parcoursRepo->findOneBy([
                        'legacyId' => (string)$pItem['id'],
                        'publication' => $pub
                    ]);

                    if (!$parcours) {
                        $parcours = new ParcoursClassique();
                        $parcours->setLegacyId((string)$pItem['id']);
                        $parcours->setPublication($pub);
                    }

                    // Champs communs
                    $parcours->setTitre($pItem['titre']);
                    $parcours->setDescription($pItem['description']);
                    $parcours->setDescriptionCourte($pItem['descriptionCourte']);
                    $parcours->setDuree($pItem['duree']);
                    $parcours->setParcoursSuggere($pItem['parcoursSuggere'] ?? "");
                    $parcours->setImagePrincipale($pItem['imagePrincipale']);

                    // Champs spécifiques aux parcours scénarisés (on vérifie l'existence)
                    if (isset($pItem['tags'])) {
                        $parcours->setTags($pItem['tags']);
                    } else {
                        $parcours->setTags([]); // Optionnel : reset si classique
                    }

                    if (isset($pItem['questions'])) {
                        $parcours->setQuestions($pItem['questions']);

                        // Pour récupérer les indices
                        if (isset($pItem['questions']['enigme_finale']['indices'])) {
                            foreach ($pItem['questions']['enigme_finale']['indices'] as $indiceData) {
                                $indice = new Indice();
                                $indice->setTitre($indiceData['value']);
                                $this->em->persist($indice);
                            }
                        }

                        if (isset($pItem['questions']['dialogues_par_oeuvre'])) {
                            foreach ($pItem['questions']['dialogues_par_oeuvre'] as $idOeuvre => $contenu) {

                                if (isset($contenu['quiz'])) {
                                    $quizData = $contenu['quiz'];

                                    $quiz = new Quiz();
                                    $quiz->setTitre($quizData['titre']);
                                    $quiz->setQuestion($quizData['question']);

                                    $this->em->persist($quiz);

                                    if (isset($quizData['reponses'])) {
                                        foreach ($quizData['reponses'] as $reponseData) {
                                            $reponse = new Reponse();
                                            $reponse->setTitre($reponseData['titre']);
                                            $reponse->setBonneReponse($reponseData['bonne_reponse'] ? 1 : 0);
                                            $reponse->setQuiz($quiz);

                                            $this->em->persist($reponse);
                                        }
                                    }
                                }
                            }
                        }
                    } else {
                        $parcours->setQuestions(null); // Reset si classique
                    }

                    $this->em->persist($parcours);

                    // Gestion des étapes (commune aux deux types)
                    foreach ($parcours->getEtapes() as $oldEtape) {
                        $this->em->remove($oldEtape);
                    }

                    if (!empty($pItem['oeuvres'])) {
                        foreach ($pItem['oeuvres'] as $etapeItem) {
                            $etape = new ParcoursClassiqueEtape();
                            $etape->setPosition($etapeItem['position']);
                            $etape->setPersonnalisation($etapeItem['personalisation'] ?? []);

                            // Liaison avec l'oeuvre via la map créée à l'étape 4
                            if (isset($oeuvreMap[(string)$etapeItem['id']])) {
                                $etape->setOeuvre($oeuvreMap[(string)$etapeItem['id']]);
                            }

                            $etape->setParcours($parcours);
                            $this->em->persist($etape);
                        }
                    }
                }
            }
        }
        $this->em->flush();
    }
}