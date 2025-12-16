<?php

namespace App\DataFixtures;

use App\Entity\Anecdote;
use App\Entity\ApiToken;
use App\Entity\Contenu;
use App\Entity\Etape;
use App\Entity\Image;
use App\Entity\Indice;
use App\Entity\Niveau;
use App\Entity\ParcoursScenarise;
use App\Entity\Quiz;
use App\Entity\Reponse;
use App\Entity\Salle;
use App\Entity\User;
use App\Factory\ApiTokenFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // On orchestre les appels ici
        $salles = $this->loadInfrastructure($manager);
        $images = $this->loadImages($manager);

        // On charge le quiz en premier car les anecdotes en ont besoin
        $quiz = $this->loadQuizAndIndices($manager, $images);

        // On charge les chaînes de contenus
        $chainesContenus = $this->loadContenus($manager, $images);

        // On charge les anecdotes (qui lient quiz et contenus)
        $anecdotes = $this->loadAnecdotes($manager, $chainesContenus, $quiz);

        // On finit par le parcours (qui lie salles et anecdotes)
        $this->loadParcoursEtapes($manager, $salles, $anecdotes);

        // Gestion des utilisateurs à part
        $this->loadUsersAndTokens($manager);

        $manager->flush();
    }

    /**
     * Crée les Niveaux et les Salles.
     * @return array<string, Salle> Retourne les salles indexées pour usage ultérieur
     */
    private function loadInfrastructure(ObjectManager $manager): array
    {
        // Niveaux
        $niveauRDC = new Niveau();
        $niveauRDC->setNom("Rez-de-chaussée");
        $manager->persist($niveauRDC);

        $niveau1 = new Niveau();
        $niveau1->setNom("1er étage");
        $manager->persist($niveau1);

        // Salles
        $salleS1 = (new Salle())->setNom("Hall")->setNiveau($niveauRDC);
        $manager->persist($salleS1);

        $salleS2 = (new Salle())->setNom("Primates")->setNiveau($niveauRDC);
        $manager->persist($salleS2);

        $salleS3 = (new Salle())->setNom("Carnivores")->setNiveau($niveau1);
        $manager->persist($salleS3);

        return [
            'S1' => $salleS1,
            'S2' => $salleS2,
            'S3' => $salleS3,
        ];
    }

    /**
     * Crée les Images.
     * @return array<string, Image>
     */
    private function loadImages(ObjectManager $manager): array
    {
        $imageC10 = new Image();
        $imageC10->setUrl("https://www.shutterstock.com/fr/search/empreinte");
        $manager->persist($imageC10);

        $imageC7 = new Image();
        $imageC7->setUrl("https://www.shutterstock.com/fr/search/gant");
        $manager->persist($imageC7);

        return [
            'C10' => $imageC10, // Empreinte
            'C7'  => $imageC7,  // Gant
        ];
    }

    /**
     * Crée les Indices, le Quiz et les Réponses.
     */
    private function loadQuizAndIndices(ObjectManager $manager, array $images): Quiz
    {
        // 1. Contenus des indices
        $contenuIndice1 = (new Contenu())
            ->setTexte("Trouvés près de Baptiste. Nécessite des mains pour être portés.")
            ->setImage($images['C7']);
        $manager->persist($contenuIndice1);

        $contenuIndice2 = (new Contenu())
            ->setTexte("Trouvée près de Hugo. Ce n'est pas une patte d'ours palmée.")
            ->setImage($images['C10']);
        $manager->persist($contenuIndice2);

        $contenuBonus = (new Contenu())
            ->setTexte("Souviens-toi, l'ours a des pattes palmées !");
        $manager->persist($contenuBonus);

        // 2. Indices
        $indice1 = (new Indice())->setTitre("Paire de Gants")->setContenu($contenuIndice1);
        $manager->persist($indice1);

        $indice2 = (new Indice())->setTitre("Empreinte fine")->setContenu($contenuIndice2);
        $manager->persist($indice2);

        $indiceBonus = (new Indice())->setTitre("Indice Bonus")->setContenu($contenuBonus);
        $manager->persist($indiceBonus);

        // 3. Quiz
        $quiz = new Quiz();
        $quiz->setTitre("Qui est le coupable ?")
            ->setQuestion("Selon tes indices (Gants + Empreintes fines), qui a volé Wilson ?")
            ->setIndice($indice1)
            ->addIndicesBonus($indiceBonus);
        $manager->persist($quiz);

        // 4. Réponses
        $reponsesData = [
            ["Le Loup", false],
            ["L'Ours Hugo", false],
            ["Le Gardien", false],
            ["Le Mandrill", true]
        ];

        foreach ($reponsesData as [$titre, $estBonne]) {
            $reponse = (new Reponse())->setTitre($titre)->setBonneReponse($estBonne)->setQuiz($quiz);
            $manager->persist($reponse);
        }

        return $quiz;
    }

    /**
     * Crée les chaînes de contenus (Hugo, Baptiste, Zarafa).
     * @return array<string, Contenu> Retourne les têtes de liste (les premiers contenus)
     */
    private function loadContenus(ObjectManager $manager, array $images): array
    {
        // --- Chaîne 3 : Hugo l'Ours (C8 -> C9 -> C10) ---
        $contenu10 = (new Contenu())
            ->setTexte("Regarde l'empreinte du voleur sur ton écran : elle a des doigts fins. Ce n'est pas un ours !")
            ->setImage($images['C10']);
        $manager->persist($contenu10);

        $contenu9 = (new Contenu())
            ->setTexte("Mes pattes sont palmées ! Ça me sert de rames pour nager dans l'océan.")
            ->setContenuSuivant($contenu10);
        $manager->persist($contenu9);

        $contenu8 = (new Contenu())
            ->setTexte("Brrr... Tu cherches le suspect ? Regarde d'abord mes pattes.")
            ->setContenuSuivant($contenu9);
        $manager->persist($contenu8);

        // --- Chaîne 2 : Baptiste l'Orang-outan (C4 -> C5 -> C6 -> C7) ---
        $contenu7 = (new Contenu())
            ->setTexte("C'est une paire de GANTS. Prends-la, ça servira de preuve !")
            ->setImage($images['C7']);
        $manager->persist($contenu7);

        $contenu6 = (new Contenu())
            ->setTexte("Le voleur n'était pas roux comme moi. Par contre, il a laissé ça en s'enfuyant...")
            ->setContenuSuivant($contenu7);
        $manager->persist($contenu6);

        $contenu5 = (new Contenu())
            ->setTexte("Tu as vu mes poils ? Je suis le seul grand singe roux. Je viens des forêts d'Asie.")
            ->setContenuSuivant($contenu6);
        $manager->persist($contenu5);

        $contenu4 = (new Contenu())
            ->setTexte("Ah, te voilà ! Zarafa t'envoie pour l'enquête ?")
            ->setContenuSuivant($contenu5);
        $manager->persist($contenu4);

        // --- Chaîne 1 : Zarafa la Girafe (C1 -> C2 -> C3) ---
        $contenu3 = (new Contenu())
            ->setTexte("Mais là, je ne peux pas bouger. Va voir Baptiste l'Orang-outan, il a vu le voleur passer !");
        $manager->persist($contenu3);

        $contenu2 = (new Contenu())
            ->setTexte("Avec mon cou de 2 mètres, je vois tout ce qui se passe dans le musée.")
            ->setContenuSuivant($contenu3);
        $manager->persist($contenu2);

        $contenu1 = (new Contenu())
            ->setTexte("Pst ! En bas ! Oui, c'est moi Zarafa. J'ai un gros problème : Wilson a disparu !")
            ->setContenuSuivant($contenu2);
        $manager->persist($contenu1);

        return [
            'tete_hugo' => $contenu8,
            'tete_baptiste' => $contenu4,
            'tete_zarafa' => $contenu1,
        ];
    }

    /**
     * Crée les anecdotes en liant les contenus et le quiz.
     * @return array<string, Anecdote>
     */
    private function loadAnecdotes(ObjectManager $manager, array $contenus, Quiz $quiz): array
    {
        // A3 - Hugo
        $anecdote3 = (new Anecdote())
            ->setTitre("Le nageur polaire")
            ->setPremierContenu($contenus['tete_hugo'])
            ->setQuiz($quiz);
        $manager->persist($anecdote3);

        // A2 - Baptiste
        $anecdote2 = (new Anecdote())
            ->setTitre("Le petit singe roux")
            ->setPremierContenu($contenus['tete_baptiste'])
            ->setAnecdoteSuivante($anecdote3);
        $manager->persist($anecdote2);

        // A1 - Zarafa
        $anecdote1 = (new Anecdote())
            ->setTitre("Une vue imprenable")
            ->setPremierContenu($contenus['tete_zarafa'])
            ->setAnecdoteSuivante($anecdote2);
        $manager->persist($anecdote1);

        return [
            'A3' => $anecdote3,
            'A2' => $anecdote2,
            'A1' => $anecdote1,
        ];
    }

    /**
     * Crée les étapes et le parcours final.
     */
    private function loadParcoursEtapes(ObjectManager $manager, array $salles, array $anecdotes): void
    {
        // Etape 3 (Hugo + Quiz)
        $etape3 = (new Etape())
            ->setOeuvreId(2)
            ->setPremiereAnecdote($anecdotes['A3'])
            ->setSalle($salles['S3']);
        $manager->persist($etape3);

        // Etape 2 (Baptiste)
        $etape2 = (new Etape())
            ->setOeuvreId(1)
            ->setPremiereAnecdote($anecdotes['A2'])
            ->setSalle($salles['S2'])
            ->setEtapeSuivante($etape3);
        $manager->persist($etape2);

        // Etape 1 (Zarafa)
        $etape1 = (new Etape())
            ->setOeuvreId(0)
            ->setPremiereAnecdote($anecdotes['A1'])
            ->setSalle($salles['S1'])
            ->setEtapeSuivante($etape2);
        $manager->persist($etape1);

        // Parcours
        $parcours = (new ParcoursScenarise())
            ->setTitre("Enquête au Muséum")
            ->setDescriptionCourte("Aide Zarafa à retrouver Wilson !")
            ->setTags(["mini", "test"])
            ->setPremiereEtape($etape1);
        $manager->persist($parcours);
    }

    /**
     * Génère les utilisateurs et les tokens.
     */
    /**
     * Génère les utilisateurs et les tokens manuellement (sans Factory)
     */
    private function loadUsersAndTokens(ObjectManager $manager): void
    {
        $users = []; // Tableau pour stocker tous les utilisateurs créés

        // =====================================================================
        // 1. CRÉATION DE L'ADMIN (Michel Mouton)
        // =====================================================================
        $admin = new User();
        $admin->setEmail("michel.mouton@groupB.com");
        $admin->setUsername("VolcanNoir");
        $admin->setPassword("IDontFeelAtAll"); // Pas de hashage comme demandé
        $admin->setRoles(['ROLE_ADMIN']); // On lui donne le rôle Admin
        $manager->persist($admin);

        $users[] = $admin; // On l'ajoute à la liste des users potentiels pour les tokens random

        // On lui crée un TOKEN SPÉCIAL ADMIN (pour pouvoir tout tester facilement)
        $adminToken = new ApiToken('TCP_ADMIN_'); // Token fixe : TCP_ADMIN_...
        $adminToken->setOwnedBy($admin);
        $adminToken->setScopes([
            // Il a besoin de ce scope pour accéder aux routes ADMIN_ONLY
            ApiToken::SCOPE_ADMIN,
            ApiToken::SCOPE_USER_EDIT,
            ApiToken::SCOPE_PARCOURS_CREATE,
            ApiToken::SCOPE_PARCOURS_EDIT
        ]);
        $manager->persist($adminToken);


        // =====================================================================
        // 2. CRÉATION DE 29 UTILISATEURS LAMBDA
        // =====================================================================
        for ($i = 1; $i <= 29; $i++) {
            $user = new User();
            $user->setEmail("user{$i}@groupB.com");
            $user->setUsername("User{$i}");
            $user->setPassword("password");
            // Roles par défaut = ROLE_USER

            $manager->persist($user);
            $users[] = $user; // Ajout au tableau
        }

        // =====================================================================
        // 3. CRÉATION DE 30 TOKENS ALÉATOIRES
        // =====================================================================
        // Correspond à : ApiTokenFactory::createMany(30, ...)
        for ($i = 0; $i < 30; $i++) {
            $token = new ApiToken();

            // 'ownedBy' => UserFactory::random()
            // On prend un utilisateur au hasard dans le tableau $users
            $randomUser = $users[array_rand($users)];
            $token->setOwnedBy($randomUser);

            // 'scopes' => [...]
            $token->setScopes([
                ApiToken::SCOPE_USER_EDIT,
                ApiToken::SCOPE_PARCOURS_CREATE
            ]);

            $manager->persist($token);
        }
    }
}
