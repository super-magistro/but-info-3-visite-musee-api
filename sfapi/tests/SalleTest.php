<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\ApiToken;
use App\Entity\Etape;
use App\Entity\Niveau;
use App\Entity\Salle;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class SalleTest extends ApiTestCase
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

    public function testGetSallesRequiresAuthentication(): void
    {
        static::createClient()->request('GET', '/api/salles');
        $this->assertResponseStatusCodeSame(401);
    }

    public function testGetSallesAsUser(): void
    {
        $client = static::createClient();
        $user = $this->createUser('valid@test.com');
        $token = $this->createToken($user, [ApiToken::SCOPE_ADMIN]);

        $client->request('GET', '/api/salles', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/Salle',
            '@id' => '/api/salles',
            '@type' => 'Collection',
        ]);
    }

    public function testSalleGettersSettersAndCollections(): void
    {
        $salle = new Salle();

        $salle->setNom('Salle 101');
        $this->assertEquals('Salle 101', $salle->getNom());

        $this->assertNull($salle->getId());

        $niveau = $this->createMock(Niveau::class);
        $niveau->method('getId')->willReturn(5);

        $salle->setNiveau($niveau);
        $this->assertSame($niveau, $salle->getNiveau());
        $this->assertEquals(5, $salle->getNiveauId());

        $etape = $this->createMock(Etape::class);

        $salle->addEtape($etape);
        $this->assertCount(1, $salle->getEtapes());
        $this->assertTrue($salle->getEtapes()->contains($etape));

        $salle->addEtape($etape);
        $this->assertCount(1, $salle->getEtapes());

        $etape->method('getSalle')->willReturn($salle);
        $salle->removeEtape($etape);
        $this->assertCount(0, $salle->getEtapes());
    }

    public function testRepository(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(Salle::class);
        $this->assertIsInt($repo->count([]));
    }
}
