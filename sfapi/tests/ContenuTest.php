<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\ApiToken;
use App\Entity\Contenu;
use App\Entity\Image;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class ContenuTest extends ApiTestCase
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

    public function testGetContenusRequiresAuthentication(): void
    {
        static::createClient()->request('GET', '/api/contenus');
        $this->assertResponseStatusCodeSame(401);
    }

    public function testGetContenusAsUser(): void
    {
        $client = static::createClient();
        $user = $this->createUser('valid@test.com');
        $token = $this->createToken($user, [ApiToken::SCOPE_ADMIN]);

        $client->request('GET', '/api/contenus', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/Contenu',
            '@id' => '/api/contenus',
            '@type' => 'Collection',
        ]);
    }

    public function testContenuEntityProperties(): void
    {
        $contenu = new Contenu();

        $contenu->setTexte('Voici un texte descriptif');
        $this->assertEquals('Voici un texte descriptif', $contenu->getTexte());
        $contenu->setTexte(null);
        $this->assertNull($contenu->getTexte());

        $this->assertNull($contenu->getImageId());
        $image = $this->createMock(Image::class);
        $image->method('getId')->willReturn(456);

        $contenu->setImage($image);
        $this->assertSame($image, $contenu->getImage());
        $this->assertEquals(456, $contenu->getImageId());

        $this->assertNull($contenu->getContenuSuivantId());
        $suivant = $this->createMock(Contenu::class);
        $suivant->method('getId')->willReturn(789);

        $contenu->setContenuSuivant($suivant);
        $this->assertSame($suivant, $contenu->getContenuSuivant());
        $this->assertEquals(789, $contenu->getContenuSuivantId());

        $this->assertNull($contenu->getId());
    }

    public function testRepositoryIsInstantiable(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(Contenu::class);
        $this->assertIsInt($repo->count([]));
    }
}
