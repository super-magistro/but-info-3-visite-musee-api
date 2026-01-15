<?php

namespace App\Service;

use App\Entity\Balise;
use App\Entity\Decoupe;
use App\Entity\Oeuvre;
use App\Entity\ParcoursClassique;
use App\Entity\Publication;
use App\Entity\Salle;
use Doctrine\ORM\EntityManagerInterface;

class JsonExportService
{
    public function __construct(
        private EntityManagerInterface $em
    )
    {
    }

    public function getFullJson(string $slug): array
    {
        $publication = $this->em->getRepository(Publication::class)->findOneBy(['slug' => $slug]);

        if (!$publication) {
            return ['error' => "Museum for slug '$slug' not found."];
        }

        // Format date to match the array structure from Import
        $dateCreation = $publication->getDateCreation();
        $dateFormatted = [
            'date' => $dateCreation->format('Y-m-d H:i:s.u'),
            'timezone_type' => 3, // Standard PHP type for named timezone
            'timezone' => $dateCreation->getTimezone()->getName()
        ];

        $data = [
            'publicationSize' => 16,
            'id' => (int)$publication->getLegacyId(),
            'version' => $publication->getVersion(),
            'intitule' => $publication->getIntitule(),
            'createur' => $publication->getCreateur(),
            'dateCreation' => $dateFormatted, // Using formatted array instead of DateTime object
            'metadonnees' => $publication->getMetadonnees(),
            'contenu' => []
        ];

        $contenu = [];

        // --- Immanquables ---
        $oeuvres = $this->em->getRepository(Oeuvre::class)->findBy([
            'publication' => $publication
        ]);
        $immanquables = [];
        foreach ($oeuvres as $oeuvre) {
            // Check strictly for not null and > -1 if logic dictates
            if ($oeuvre->getPositionImmanquable() !== null && $oeuvre->getPositionImmanquable() > -1) {
                $immanquables[] = [
                    'idOeuvre' => (string)$oeuvre->getLegacyId(),
                    'position' => (string)$oeuvre->getPositionImmanquable()
                ];
            }
        }
        usort($immanquables, fn($a, $b) => $a['position'] <=> $b['position']);
        $contenu['immanquables'] = $immanquables;

        // --- Découpes (floors) ---
        $decoupes = $this->em->getRepository(Decoupe::class)->findBy([
            'publication' => $publication
        ]);
        $contenu['decoupes'] = array_map(function (Decoupe $d) {
            return [
                'id' => (string)$d->getLegacyId(),
                'nom' => $d->getNom(),
                'carte' => $d->getCarte(),
                'niveau' => $d->getNiveau(),
                'defaut' => $d->isDefaut()
            ];
        }, $decoupes);

        // --- Salles ---
        $salles = $this->em->getRepository(Salle::class)->findBy([
            'publication' => $publication
        ]);
        $contenu['salles'] = array_map(function (Salle $s) {
            return [
                'id' => (string)$s->getLegacyId(),
                'nom' => $s->getNom(),
                'decoupe' => (string)$s->getDecoupe()?->getLegacyId()
            ];
        }, $salles);

        // --- Balises ---
        $balises = $this->em->getRepository(Balise::class)->findBy([
            'publication' => $publication
        ]);
        $contenu['balises'] = array_map(function (Balise $b) {
            $oeuvresIds = [];
            foreach ($b->getOeuvres() as $o) {
                // Ensure ID format matches import (int vs string depending on raw JSON)
                $oeuvresIds[] = (int)$o->getLegacyId();
            }

            return [
                'id' => (string)$b->getLegacyId(),
                'minor' => $b->getMinor(),
                'major' => $b->getMajor(),
                'lat_user' => $b->getLatUser(),
                'long_user' => $b->getLongUser(),
                'oeuvres_id' => $oeuvresIds,
                'salle_id' => $b->getSalle() ? (int)$b->getSalle()->getLegacyId() : null
            ];
        }, $balises);

        // --- FR : Oeuvres ---
        $oeuvresFormatted = array_map(function (Oeuvre $o) {
            $anecdotes = [];
            foreach ($o->getAnecdotes() as $anec) {
                $anecdotes[] = [
                    'id' => (int)$anec->getLegacyId(),
                    'titre' => $anec->getTitre(),
                    'itemsContenu' => $anec->getItemsContenu()
                ];
            }

            $images = $o->getImages() ?? [];

            return [
                'nom' => $o->getNom(),
                'description' => $o->getDescription(),
                'anecdotesHorsParcours' => $anecdotes,
                'date' => $o->getDate(),
                'localisation' => $o->getLocalisation(),
                'id' => (string)$o->getLegacyId(),
                'auteur' => $o->getAuteur(),
                'imageLocalisation' => $images['imageLocalisation'] ?? null,
                'imageOeuvre' => $images['imageOeuvre'] ?? null,
                'audios' => [],
                'videos' => [],
                'salle' => (string)$o->getSalle()?->getLegacyId(),
                'coordonnees' => $o->getCoordonnees(),
                'urlQrCode' => $o->getUrlQrCode()
            ];
        }, $oeuvres);

        $contenu['Fr']['oeuvres'] = $oeuvresFormatted;

        // --- FR : Parcours (Classiques et Scénarisés) ---
        $parcoursEntities = $this->em->getRepository(ParcoursClassique::class)->findBy([
            'publication' => $publication
        ]);

        $parcoursClassiques = [];
        $parcoursScenarises = [];

        foreach ($parcoursEntities as $p) {
            // Préparation des étapes (commune aux deux types)
            $etapes = [];
            foreach ($p->getEtapes() as $etape) {
                $etapes[] = [
                    'id' => (string)$etape->getOeuvre()->getLegacyId(),
                    'position' => (int)$etape->getPosition(),
                    'personalisation' => $etape->getPersonnalisation() ?? []
                ];
            }

            // Construction du tableau de base
            $pData = [
                'parcoursSuggere' => $p->getParcoursSuggere() ?? "",
                'id' => $p->getLegacyId(), // Cast en int pour correspondre au JSON Flutter
                'duree' => $p->getDuree(),
                'titre' => $p->getTitre(),
                'description' => $p->getDescription(),
                'descriptionCourte' => $p->getDescriptionCourte(),
                'imagePrincipale' => $p->getImagePrincipale(),
                'oeuvres' => $etapes
            ];

            // Distribution selon le type (présence de questions)
            if ($p->getQuestions() !== null && !empty($p->getQuestions())) {
                // C'est un parcours scénarisé : on ajoute les champs spécifiques
                $pData['tags'] = $p->getTags() ?? [];
                $pData['questions'] = $p->getQuestions();
                $parcoursScenarises[] = $pData;
            } else {
                // C'est un parcours classique
                $parcoursClassiques[] = $pData;
            }
        }

        // Ajout dans l'arborescence finale
        $contenu['Fr']['parcours'] = $parcoursClassiques;
        $contenu['Fr']['parcoursScenarise'] = $parcoursScenarises;

        $contenu['Fr']['parcoursMoment'] = $publication->getParcoursMoment();

        $data['contenu'] = $contenu;

        return $data;
    }
}