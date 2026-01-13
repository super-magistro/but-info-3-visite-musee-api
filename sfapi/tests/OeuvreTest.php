<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\Anecdote;
use App\Entity\ApiToken;
use App\Entity\Balise;
use App\Entity\Oeuvre;
use App\Entity\Salle;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class OeuvreTest extends ApiTestCase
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

        $client->request('GET', '/api/oeuvres', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/Oeuvre',
            '@id' => '/api/oeuvres',
            '@type' => 'Collection',
        ]);
    }

    public function testOeuvreProperties(): void
    {
        $oeuvre = new Oeuvre();

        $oeuvre->setNom('La Joconde')
            ->setDescription('Un portrait célèbre')
            ->setDate('1503')
            ->setLocalisation('1er étage')
            ->setAuteur('Vinci')
            ->setUrlQrCode('url')
            ->setPositionImmanquable(1);

        $this->assertEquals('La Joconde', $oeuvre->getNom());
        $this->assertEquals('Un portrait célèbre', $oeuvre->getDescription());
        $this->assertEquals('1503', $oeuvre->getDate());
        $this->assertEquals('1er étage', $oeuvre->getLocalisation());
        $this->assertEquals('Vinci', $oeuvre->getAuteur());
        $this->assertEquals('url', $oeuvre->getUrlQrCode());
        $this->assertEquals(1, $oeuvre->getPositionImmanquable());

        $coords = ['x' => 10, 'y' => 20];
        $oeuvre->setCoordonnees($coords);
        $this->assertEquals($coords, $oeuvre->getCoordonnees());

        $images = ['principale' => 'img1.jpg', 'localisation' => 'map.jpg'];
        $oeuvre->setImages($images);
        $this->assertCount(2, $oeuvre->getImages());
    }

    public function testRelations(): void
    {
        $oeuvre = new Oeuvre();
        $anecdote = $this->createMock(Anecdote::class);
        $balise = $this->createMock(Balise::class);
        $salle = $this->createMock(Salle::class);

        $oeuvre->setSalle($salle);
        $this->assertSame($salle, $oeuvre->getSalle());

        $oeuvre->addAnecdote($anecdote);
        $this->assertCount(1, $oeuvre->getAnecdotes());
        $oeuvre->addAnecdote($anecdote); // Test doublon
        $this->assertCount(1, $oeuvre->getAnecdotes());

        $oeuvre->addBalise($balise);
        $this->assertCount(1, $oeuvre->getBalises());

        $anecdote->method('getOeuvre')->willReturn($oeuvre);
        $oeuvre->removeAnecdote($anecdote);
        $this->assertCount(0, $oeuvre->getAnecdotes());

        $oeuvre->removeBalise($balise);
        $this->assertCount(0, $oeuvre->getBalises());
    }

    public function testRepositoryCount(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(Oeuvre::class);
        $this->assertIsInt($repo->count([]));
    }
}
