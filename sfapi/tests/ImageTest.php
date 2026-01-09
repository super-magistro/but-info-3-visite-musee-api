<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\ApiToken;
use App\Entity\Contenu;
use App\Entity\Image;
use App\Entity\User;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class ImageTest extends ApiTestCase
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

    public function testGetImagesRequiresAuthentication(): void
    {
        static::createClient()->request('GET', '/api/images');
        $this->assertResponseStatusCodeSame(401);
    }

    public function testGetImagesAsUser(): void
    {
        $client = static::createClient();
        $user = $this->createUser('valid@test.com');
        $token = $this->createToken($user, [ApiToken::SCOPE_ADMIN]);

        $client->request('GET', '/api/images', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/Image',
            '@id' => '/api/images',
            '@type' => 'Collection',
        ]);
    }

    public function testImagePropertiesAndCollections(): void
    {
        $image = new Image();

        $this->assertNull($image->getId());

        $image->setUrl('https://exemple.com/photo.jpg')
            ->setAuteur('Jean Mineur')
            ->setSignature('© 2024')
            ->setLegende('Une belle vue');

        $this->assertEquals('https://exemple.com/photo.jpg', $image->getUrl());
        $this->assertEquals('Jean Mineur', $image->getAuteur());
        $this->assertEquals('© 2024', $image->getSignature());
        $this->assertEquals('Une belle vue', $image->getLegende());

        $image->setAuteur(null);
        $this->assertNull($image->getAuteur());

        $contenu = $this->createMock(Contenu::class);

        $image->addContenu($contenu);
        $this->assertCount(1, $image->getContenus());
        $this->assertTrue($image->getContenus()->contains($contenu));

        $image->addContenu($contenu);
        $this->assertCount(1, $image->getContenus());

        $contenu->method('getImage')->willReturn($image);
        $image->removeContenu($contenu);
        $this->assertCount(0, $image->getContenus());
    }
}
