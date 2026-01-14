<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\ApiToken;
use App\Entity\Publication;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class PublicationTest extends ApiTestCase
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

        $client->request('GET', '/api/publications', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/Publication',
            '@id' => '/api/publications',
            '@type' => 'Collection',
        ]);
    }

    public function testGetCollection(): void
    {
        static::createClient()->request('GET', '/api/publications');
        $this->assertResponseIsSuccessful();
    }

    public function testLegacyExportRouteFail(): void
    {
        $client = static::createClient();

        $client->request('GET', '/api/export/legacy');
        $this->assertResponseStatusCodeSame(400);
    }

    public function testPublicationProperties(): void
    {
        $publication = new Publication();
        $now = new \DateTimeImmutable();
        $meta = ['nomMusee' => 'Louvre', 'couleurs' => ['#FFF', '#000']];

        $publication->setIntitule('Version Été 2026')
            ->setVersion('2.0.1')
            ->setCreateur('Admin')
            ->setDateCreation($now)
            ->setMetadonnees($meta)
            ->setParcoursMoment('Parcours 2')
            ->setSlug('musee-louvre-2026');

        $this->assertEquals('Version Été 2026', $publication->getIntitule());
        $this->assertEquals('2.0.1', $publication->getVersion());
        $this->assertEquals('Admin', $publication->getCreateur());
        $this->assertEquals($now, $publication->getDateCreation());
        $this->assertEquals($meta, $publication->getMetadonnees());
        $this->assertEquals('Parcours 2', $publication->getParcoursMoment());
        $this->assertEquals('musee-louvre-2026', $publication->getSlug());

        if (method_exists($publication, 'setLegacyId')) {
            $publication->setLegacyId(101);
            $this->assertEquals(101, $publication->getLegacyId());
        }
    }

    public function testRepository(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(Publication::class);
        $this->assertIsInt($repo->count([]));
    }
}
