<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\ApiToken;
use App\Entity\Decoupe;
use App\Entity\Oeuvre;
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

    private function getSalle(): Salle
    {
        return new Salle();
    }

    public function testSalleGettersSettersAndCollections(): void
    {
        $salle = new Salle();

        $salle->setNom('Salle 101');
        $this->assertEquals('Salle 101', $salle->getNom());

        $this->assertNull($salle->getId());
    }

    public function testRelationDecoupe(): void
    {
        $salle = $this->getSalle();
        $decoupe = $this->createMock(Decoupe::class);

        $salle->setDecoupe($decoupe);
        $this->assertSame($decoupe, $salle->getDecoupe());
    }

    public function testOeuvresCollection(): void
    {
        $salle = $this->getSalle();
        $oeuvre = $this->createMock(Oeuvre::class);

        $salle->addOeuvre($oeuvre);
        $this->assertTrue($salle->getOeuvres()->contains($oeuvre));

        $oeuvre->method('getSalle')->willReturn($salle);
        $oeuvre->expects($this->once())->method('setSalle')->with(null);

        $salle->removeOeuvre($oeuvre);
        $this->assertFalse($salle->getOeuvres()->contains($oeuvre));
    }


    public function testTraits(): void
    {
        $salle = $this->getSalle();

        if (method_exists($salle, 'setLegacyId')) {
            $salle->setLegacyId('OLD_123');
            $this->assertEquals('OLD_123', $salle->getLegacyId());
        }
    }

    public function testRepository(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(Salle::class);
        $this->assertIsInt($repo->count([]));
    }
}
