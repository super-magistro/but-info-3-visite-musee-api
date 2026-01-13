<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\ApiToken;
use App\Entity\Decoupe;
use App\Entity\Salle;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class DecoupeTest extends ApiTestCase
{
    use ResetDatabase;

    protected static ?bool $alwaysBootKernel = false;

    private function getEntityManager()
    {
        return self::getContainer()->get('doctrine')->getManager();
    }

    private function createUser(string $email): User
    {
        $user = new User();
        $user->setEmail($email);
        $user->setUsername('TestUser');
        $user->setPassword('password');

        $em = $this->getEntityManager();
        $em->persist($user);
        $em->flush();

        return $user;
    }

    private function createToken(User $owner, array $scopes = [], string $expireIn = '+1 hour'): ApiToken
    {
        $em = $this->getEntityManager();
        if ($owner->getId()) {
            $owner = $em->getRepository(User::class)->find($owner->getId());
        }

        $token = new ApiToken();
        $token->setOwnedBy($owner);
        $token->setScopes($scopes);
        $token->setExpiresAt(new \DateTimeImmutable($expireIn));

        $em->persist($token);
        $em->flush();

        return $token;
    }

    public function testGetCollectionUnauthorized(): void
    {
        static::createClient()->request('GET', '/api/anecdotes');
        $this->assertResponseStatusCodeSame(401);
    }

    public function testGetCollectionAsUser(): void
    {
        $client = static::createClient();
        $user = $this->createUser('valid@test.com');
        $token = $this->createToken($user, [ApiToken::SCOPE_ADMIN]);

        $client->request('GET', '/api/decoupes', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/Decoupe',
            '@id' => '/api/decoupes',
            '@type' => 'Collection',
        ]);
    }

    public function testDecoupeEntity(): void
    {
        $decoupe = new Decoupe();
        $salle = $this->createMock(Salle::class);

        $decoupe->setNom('Rez-de-chaussée')
            ->setNiveau('Niveau 0')
            ->setDefaut(true);

        $this->assertEquals('Rez-de-chaussée', $decoupe->getNom());
        $this->assertEquals('Niveau 0', $decoupe->getNiveau());
        $this->assertTrue($decoupe->isDefaut());

        $carteData = ['url' => 'plan_rde.svg', 'dimensions' => [1024, 768]];
        $decoupe->setCarte($carteData);
        $this->assertEquals($carteData, $decoupe->getCarte());

        $decoupe->addSalle($salle);
        $this->assertCount(1, $decoupe->getSalles());

        $decoupe->addSalle($salle);
        $this->assertCount(1, $decoupe->getSalles());
    }

    public function testRepository(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(Decoupe::class);
        $this->assertIsInt($repo->count([]));
    }
}
