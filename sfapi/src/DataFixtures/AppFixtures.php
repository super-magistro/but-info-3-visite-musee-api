<?php

namespace App\DataFixtures;

use App\Entity\Anecdote;
use App\Entity\Contenu;
use App\Entity\Etape;
use App\Entity\Image;
use App\Entity\Indice;
use App\Entity\Niveau;
use App\Entity\ParcoursScenarise;
use App\Entity\Quiz;
use App\Entity\Reponse;
use App\Entity\Salle;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $this->initFixtures($manager);
        $manager->flush();
    }

    private function initFixtures(ObjectManager $manager): void
    {
        // =========================================================================
        // 1. NIVEAUX & SALLES
        // =========================================================================

        // Niveaux
        $niveauRDC = new Niveau();
        $niveauRDC->setNom("Rez-de-chaussée");
        $manager->persist($niveauRDC);

        $niveau1 = new Niveau();
        $niveau1->setNom("1er étage");
        $manager->persist($niveau1);

        // Salles
        $salleS1 = new Salle(); // Hall
        $salleS1->setNom("Hall")->setNiveau($niveauRDC);
        $manager->persist($salleS1);

        $salleS2 = new Salle(); // Primates
        $salleS2->setNom("Primates")->setNiveau($niveauRDC);
        $manager->persist($salleS2);

        $salleS3 = new Salle(); // Carnivores
        $salleS3->setNom("Carnivores")->setNiveau($niveau1);
        $manager->persist($salleS3);

        // =========================================================================
        // 2. IMAGES
        // =========================================================================

        // Image Empreinte (pour C10)
        $imageC10 = new Image();
        $imageC10->setUrl("https://www.shutterstock.com/fr/search/empreinte");
        $manager->persist($imageC10);

        // Image Gant (pour C7)
        $imageC7 = new Image();
        $imageC7->setUrl("https://www.shutterstock.com/fr/search/gant");
        $manager->persist($imageC7);

        // =========================================================================
        // 3. CONTENUS (Chaînage inversé pour faciliter les liens)
        // =========================================================================

        // --- Chaîne 3 : Hugo l'Ours (C8 -> C9 -> C10) ---
        $contenu10 = new Contenu();
        $contenu10->setTexte("Regarde l'empreinte du voleur sur ton écran : elle a des doigts fins. Ce n'est pas un ours !")
            ->setImage($imageC10)
            ->setContenuSuivant(null);
        $manager->persist($contenu10);

        $contenu9 = new Contenu();
        $contenu9->setTexte("Mes pattes sont palmées ! Ça me sert de rames pour nager dans l'océan.")
            ->setImage(null)
            ->setContenuSuivant($contenu10);
        $manager->persist($contenu9);

        $contenu8 = new Contenu();
        $contenu8->setTexte("Brrr... Tu cherches le suspect ? Regarde d'abord mes pattes.")
            ->setImage(null)
            ->setContenuSuivant($contenu9);
        $manager->persist($contenu8);


        // --- Chaîne 2 : Baptiste l'Orang-outan (C4 -> C5 -> C6 -> C7) ---
        $contenu7 = new Contenu();
        $contenu7->setTexte("C'est une paire de GANTS. Prends-la, ça servira de preuve !")
            ->setImage($imageC7)
            ->setContenuSuivant(null);
        $manager->persist($contenu7);

        $contenu6 = new Contenu();
        $contenu6->setTexte("Le voleur n'était pas roux comme moi. Par contre, il a laissé ça en s'enfuyant...")
            ->setImage(null)
            ->setContenuSuivant($contenu7);
        $manager->persist($contenu6);

        $contenu5 = new Contenu();
        $contenu5->setTexte("Tu as vu mes poils ? Je suis le seul grand singe roux. Je viens des forêts d'Asie.")
            ->setImage(null)
            ->setContenuSuivant($contenu6);
        $manager->persist($contenu5);

        $contenu4 = new Contenu();
        $contenu4->setTexte("Ah, te voilà ! Zarafa t'envoie pour l'enquête ?")
            ->setImage(null)
            ->setContenuSuivant($contenu5);
        $manager->persist($contenu4);


        // --- Chaîne 1 : Zarafa la Girafe (C1 -> C2 -> C3) ---
        $contenu3 = new Contenu();
        $contenu3->setTexte("Mais là, je ne peux pas bouger. Va voir Baptiste l'Orang-outan, il a vu le voleur passer !")
            ->setImage(null)
            ->setContenuSuivant(null);
        $manager->persist($contenu3);

        $contenu2 = new Contenu();
        $contenu2->setTexte("Avec mon cou de 2 mètres, je vois tout ce qui se passe dans le musée.")
            ->setImage(null)
            ->setContenuSuivant($contenu3);
        $manager->persist($contenu2);

        $contenu1 = new Contenu();
        $contenu1->setTexte("Pst ! En bas ! Oui, c'est moi Zarafa. J'ai un gros problème : Wilson a disparu !")
            ->setImage(null)
            ->setContenuSuivant($contenu2);
        $manager->persist($contenu1);

        $contenuBonus = new Contenu();
        $contenuBonus->setTexte("Souviens-toi, l'ours a des pattes palmées !")
            ->setImage(null)
            ->setContenuSuivant(null);
        $manager->persist($contenuBonus);


        // =========================================================================
        // 4. QUIZ, INDICES & RÉPONSES (Liés à l'étape finale)
        // =========================================================================

        // --- Création des Contenus pour les Indices (Texte + Image) ---

        // Contenu pour l'indice 1 (Gants) - On réutilise l'image $imageC7
        $contenuIndice1 = new Contenu();
        $contenuIndice1->setTexte("Trouvés près de Baptiste. Nécessite des mains pour être portés.")
            ->setImage($imageC7) // On réutilise l'image du gant définie plus haut
            ->setContenuSuivant(null);
        $manager->persist($contenuIndice1);

        // Contenu pour l'indice 2 (Empreinte) - On réutilise l'image $imageC10
        $contenuIndice2 = new Contenu();
        $contenuIndice2->setTexte("Trouvée près de Hugo. Ce n'est pas une patte d'ours palmée.")
            ->setImage($imageC10) // On réutilise l'image de l'empreinte
            ->setContenuSuivant(null);
        $manager->persist($contenuIndice2);


        // --- Création des Indices liée aux Contenus ---

        $indice1 = new Indice();
        $indice1->setTitre("Paire de Gants")
            ->setContenu($contenuIndice1); // On passe l'OBJET Contenu, pas une string
        $manager->persist($indice1);

        $indice2 = new Indice();
        $indice2->setTitre("Empreinte fine")
            ->setContenu($contenuIndice2); // On passe l'OBJET Contenu
        $manager->persist($indice2);

        $indiceBonus = new Indice();
        $indiceBonus->setTitre("Souviens-toi, l'ours a des pattes palmées !")
            ->setContenu($contenuBonus); // On passe l'OBJET Contenu
        $manager->persist($indiceBonus);


        // --- Quiz Q1 ---
        $quiz = new Quiz();
        $quiz->setTitre("Qui est le coupable ?")
            ->setQuestion("Selon tes indices (Gants + Empreintes fines), qui a volé Wilson ?")
            ->setIndice($indice1) // Indice principal affiché si on demande de l'aide
            ->addIndicesBonus($indiceBonus);
        $manager->persist($quiz);

        // --- Réponses ---
        $reponse1 = new Reponse();
        $reponse1->setTitre("Le Loup")->setBonneReponse(false)->setQuiz($quiz);
        $manager->persist($reponse1);

        $reponse2 = new Reponse();
        $reponse2->setTitre("L'Ours Hugo")->setBonneReponse(false)->setQuiz($quiz);
        $manager->persist($reponse2);

        $reponse3 = new Reponse();
        $reponse3->setTitre("Le Gardien")->setBonneReponse(false)->setQuiz($quiz);
        $manager->persist($reponse3);

        $reponse4 = new Reponse();
        $reponse4->setTitre("Le Mandrill")->setBonneReponse(true)->setQuiz($quiz);
        $manager->persist($reponse4);


        // =========================================================================
        // 5. ANECDOTES
        // =========================================================================

        // A3 - Hugo
        $anecdote3 = new Anecdote();
        $anecdote3->setTitre("Le nageur polaire")
            ->setPremierContenu($contenu8)
            ->setAnecdoteSuivante(null)
            ->setQuiz($quiz); // Fin des anecdotes
        $manager->persist($anecdote3);

        // A2 - Baptiste
        $anecdote2 = new Anecdote();
        $anecdote2->setTitre("Le petit singe roux")
            ->setPremierContenu($contenu4)
            ->setAnecdoteSuivante($anecdote3);
        $manager->persist($anecdote2);

        // A1 - Zarafa
        $anecdote1 = new Anecdote();
        $anecdote1->setTitre("Une vue imprenable")
            ->setPremierContenu($contenu1)
            ->setAnecdoteSuivante($anecdote2);
        $manager->persist($anecdote1);


        // =========================================================================
        // 6. ETAPES (Chaînage inversé)
        // =========================================================================

        // Etape 3 (Hugo + Quiz)
        $etape3 = new Etape();
        $etape3->setOeuvreId(2) // Hugo
        ->setPremiereAnecdote($anecdote3)
            ->setSalle($salleS3)
            ->setEtapeSuivante(null);
        $manager->persist($etape3);

        // Etape 2 (Baptiste)
        $etape2 = new Etape();
        $etape2->setOeuvreId(1) // Baptiste
        ->setPremiereAnecdote($anecdote2)
            ->setSalle($salleS2)
            ->setEtapeSuivante($etape3);
        $manager->persist($etape2);

        // Etape 1 (Zarafa)
        $etape1 = new Etape();
        $etape1->setOeuvreId(0) // Zarafa
        ->setPremiereAnecdote($anecdote1)
            ->setSalle($salleS1)
            ->setEtapeSuivante($etape2);
        $manager->persist($etape1);


        // =========================================================================
        // 7. PARCOURS
        // =========================================================================
        $parcours = new ParcoursScenarise();
        $parcours->setTitre("Enquête au Muséum")
            ->setDescriptionCourte("Aide Zarafa à retrouver Wilson !")
            ->setTags(["mini", "test"])
            ->setPremiereEtape($etape1);
        $manager->persist($parcours);
    }
}