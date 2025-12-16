<?php

namespace App\Tests;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Zenstruck\Foundry\Test\ResetDatabase;

class DatabaseTest extends KernelTestCase
{
    // On garde le nettoyage automatique
    use ResetDatabase;

    public function testUserPersistence(): void
    {
        // 1. Démarrage du noyau
        self::bootKernel();
        $container = static::getContainer();
        $em = $container->get('doctrine')->getManager();

        // 2. Création de l'objet
        $user = new User();
        $user->setEmail('dbtest@example.com');
        $user->setUsername('DbUser'); // C'est lui qu'on veut vérifier
        $user->setPassword('password');

        // 3. Sauvegarde
        $em->persist($user);
        $em->flush();

        // 4. On vide la mémoire de Doctrine pour forcer une relecture BDD
        $userId = $user->getId();
        $em->clear();

        // 5. Vérification
        $this->assertNotNull($userId, "L'ID ne doit pas être null après le flush");

        $savedUser = $em->getRepository(User::class)->find($userId);

        $this->assertNotNull($savedUser, "L'utilisateur doit être trouvé en base");
        $this->assertEquals('DbUser', $savedUser->getUsername(), "Le username doit être sauvegardé en base");

        echo "\nSUCCÈS : La base de données fonctionne correctement !\n";
    }
}