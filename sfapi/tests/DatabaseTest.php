<?php

namespace App\Tests;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Zenstruck\Foundry\Test\ResetDatabase;

class DatabaseTest extends KernelTestCase
{
    // We keep automatic cleanup
    use ResetDatabase;

    public function testUserPersistence(): void
    {
        // 1. Boot the kernel
        self::bootKernel();
        $container = static::getContainer();
        $em = $container->get('doctrine')->getManager();

        // 2. Object creation
        $user = new User();
        $user->setEmail('dbtest@example.com');
        $user->setUsername('DbUser'); // This is the one we want to verify
        $user->setPassword('password');

        // 3. Save
        $em->persist($user);
        $em->flush();

        // 4. Clear Doctrine memory to force a DB re-read
        $userId = $user->getId();
        $em->clear();

        // 5. Verification
        $this->assertNotNull($userId, "The ID should not be null after flush");

        $savedUser = $em->getRepository(User::class)->find($userId);

        $this->assertNotNull($savedUser, "The user must be found in the database");
        $this->assertEquals('DbUser', $savedUser->getUsername(), "The username must be saved in the database");

        echo "\nSUCCESS: The database is working correctly!\n";
    }
}