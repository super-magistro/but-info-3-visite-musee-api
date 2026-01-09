<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\ApiToken;
use App\Entity\Niveau;
use App\Entity\Salle;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class NiveauTest extends ApiTestCase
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

    public function testGetNiveauxRequiresAuthentication(): void
    {
        static::createClient()->request('GET', '/api/niveaux');
        $this->assertResponseStatusCodeSame(401);
    }

    public function testGetNiveauxAsUser(): void
    {
        $client = static::createClient();
        $user = $this->createUser('valid@test.com');
        $token = $this->createToken($user, [ApiToken::SCOPE_ADMIN]);

        $client->request('GET', '/api/niveaux', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/Niveau',
            '@id' => '/api/niveaux',
            '@type' => 'Collection',
        ]);
    }

    public function testNiveauEntity(): void
    {
        $niveau = new Niveau();
        $salle = $this->createMock(Salle::class);

        $niveau->setNom('Premier Étage');
        $this->assertEquals('Premier Étage', $niveau->getNom());

        $niveau->addSalle($salle);
        $this->assertCount(1, $niveau->getSalles());

        $niveau->addSalle($salle);
        $this->assertCount(1, $niveau->getSalles());

        $salle->method('getNiveau')->willReturn($niveau);
        $niveau->removeSalle($salle);
        $this->assertCount(0, $niveau->getSalles());

        $this->assertNull($niveau->getId());
    }

    public function testRepositoryCount(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(Niveau::class);
        $this->assertIsInt($repo->count([]));
    }
}
