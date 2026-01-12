<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\Anecdote;
use App\Entity\ApiToken;
use App\Entity\Etape;
use App\Entity\Salle;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class EtapeTest extends ApiTestCase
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

    public function testGetEtapesRequiresAuthentication(): void
    {
        static::createClient()->request('GET', '/api/etapes');
        $this->assertResponseStatusCodeSame(401);
    }

    public function testGetEtapesAsUser(): void
    {
        $client = static::createClient();
        $user = $this->createUser('valid@test.com');
        $token = $this->createToken($user, [ApiToken::SCOPE_ADMIN]);

        $client->request('GET', '/api/etapes', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/Etape',
            '@id' => '/api/etapes',
            '@type' => 'Collection',
        ]);
    }

    public function testEtapePropertiesAndGetters(): void
    {
        $etape = new Etape();

        $etape->setOeuvreId(42);
        $this->assertEquals(42, $etape->getOeuvreId());

        $this->assertNull($etape->getSalleeId());
        $salle = $this->createMock(Salle::class);
        $salle->method('getId')->willReturn(1);
        $etape->setSalle($salle);
        $this->assertSame($salle, $etape->getSalle());
        $this->assertEquals(1, $etape->getSalleeId());

        $this->assertNull($etape->getPremiereAnecdoteId());
        $anecdote = $this->createMock(Anecdote::class);
        $anecdote->method('getId')->willReturn(10);
        $etape->setPremiereAnecdote($anecdote);
        $this->assertSame($anecdote, $etape->getPremiereAnecdote());
        $this->assertEquals(10, $etape->getPremiereAnecdoteId());

        $this->assertNull($etape->getEtapeSuivanteId());
        $suivante = $this->createMock(Etape::class);
        $suivante->method('getId')->willReturn(2);
        $etape->setEtapeSuivante($suivante);
        $this->assertSame($suivante, $etape->getEtapeSuivante());
        $this->assertEquals(2, $etape->getEtapeSuivanteId());

        $this->assertNull($etape->getId());
    }

    public function testRepositoryCount(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(Etape::class);
        $this->assertIsInt($repo->count([]));
    }
}
