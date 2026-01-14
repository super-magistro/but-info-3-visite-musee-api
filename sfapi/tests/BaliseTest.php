<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\ApiToken;
use App\Entity\Balise;
use App\Entity\Oeuvre;
use App\Entity\Salle;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class BaliseTest extends ApiTestCase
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

    public function testGetCollectionAsUser(): void
    {
        $client = static::createClient();
        $user = $this->createUser('valid@test.com');
        $token = $this->createToken($user, [ApiToken::SCOPE_ADMIN]);

        $client->request('GET', '/api/balises', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/Balise',
            '@id' => '/api/balises',
            '@type' => 'Collection',
        ]);
    }

    public function testBaliseProperties(): void
    {
        $balise = new Balise();

        $this->assertEquals("0.00", $balise->getLatUser());
        $this->assertEquals("0.00", $balise->getLongUser());

        $balise->setMajor(10)
            ->setMinor(5)
            ->setLatUser("46.15")
            ->setLongUser("-1.15");

        $this->assertEquals(10, $balise->getMajor());
        $this->assertEquals(5, $balise->getMinor());
        $this->assertEquals("46.15", $balise->getLatUser());
        $this->assertEquals("-1.15", $balise->getLongUser());
    }

    public function testRelations(): void
    {
        $balise = new Balise();
        $salle = $this->createMock(Salle::class);
        $oeuvre = $this->createMock(Oeuvre::class);

        $balise->setSalle($salle);
        $this->assertSame($salle, $balise->getSalle());

        $balise->addOeuvre($oeuvre);
        $this->assertCount(1, $balise->getOeuvres());

        $balise->addOeuvre($oeuvre);
        $this->assertCount(1, $balise->getOeuvres());

        $balise->removeOeuvre($oeuvre);
        $this->assertCount(0, $balise->getOeuvres());
    }

    public function testRepositoryCount(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(Balise::class);
        $this->assertIsInt($repo->count([]));
    }
}
