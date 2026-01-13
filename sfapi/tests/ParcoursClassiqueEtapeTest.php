<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\ApiToken;
use App\Entity\Oeuvre;
use App\Entity\ParcoursClassique;
use App\Entity\ParcoursClassiqueEtape;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class ParcoursClassiqueEtapeTest extends ApiTestCase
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

        $client->request('GET', '/api/parcours_classique_etapes', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/ParcoursClassiqueEtape',
            '@id' => '/api/parcours_classique_etapes',
            '@type' => 'Collection',
        ]);
    }

    public function testEntityProperties(): void
    {
        $etape = new ParcoursClassiqueEtape();
        $parcours = $this->createMock(ParcoursClassique::class);
        $oeuvre = $this->createMock(Oeuvre::class);

        $customData = ['titre_alternatif' => 'La Joconde (zoom)', 'zoom' => 1.5];

        $etape->setParcours($parcours)
            ->setOeuvre($oeuvre)
            ->setPosition(5)
            ->setPersonnalisation($customData);

        $this->assertSame($parcours, $etape->getParcours());
        $this->assertSame($oeuvre, $etape->getOeuvre());
        $this->assertEquals(5, $etape->getPosition());
        $this->assertEquals($customData, $etape->getPersonnalisation());

        if (method_exists($etape, 'setLegacyId')) {
            $etape->setLegacyId(999);
            $this->assertEquals(999, $etape->getLegacyId());
        }
    }

    public function testRepositoryIsInstantiable(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(ParcoursClassiqueEtape::class);
        $this->assertIsInt($repo->count([]));
    }
}
