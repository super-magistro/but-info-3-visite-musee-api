<?php

namespace App\Tests;

use App\Entity\ApiToken;
use App\Entity\User;
use App\Factory\ApiTokenFactory;
use App\Factory\UserFactory;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class FactoriesTest extends KernelTestCase
{
    // ResetDatabase vide la DB avant chaque test, Factories initialise Foundry
    use ResetDatabase, Factories;

    public function testUserFactoryCreatesValidUser(): void
    {
        $user = UserFactory::createOne();

        $this->assertInstanceOf(User::class, $user->_real());

        $this->assertNotNull($user->getEmail());
        $this->assertNotNull($user->getUsername());
        $this->assertEquals('password', $user->getPassword());
        $this->assertIsArray($user->getRoles());
    }

    public function testApiTokenFactoryCreatesValidToken(): void
    {
        $apiToken = ApiTokenFactory::createOne();

        $this->assertInstanceOf(ApiToken::class, $apiToken->_real());

        $this->assertInstanceOf(User::class, $apiToken->getOwnedBy());
        $this->assertIsArray($apiToken->getScopes());
    }

    public function testUserFactoryWithCustomData(): void
    {
        $user = UserFactory::createOne([
            'username' => 'admin_test',
            'roles' => ['ROLE_ADMIN']
        ]);

        $this->assertEquals('admin_test', $user->getUsername());
        $this->assertContains('ROLE_ADMIN', $user->getRoles());
    }
}
