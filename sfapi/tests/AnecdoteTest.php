<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\Anecdote;
use App\Entity\ApiToken;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class AnecdoteTest extends ApiTestCase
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

    public function testGetCollectionUnauthorized(): void
    {
        static::createClient()->request('GET', '/api/anecdotes');
        $this->assertResponseStatusCodeSame(401);
    }

    public function testGetCollectionAsUser(): void
    {
        $client = static::createClient();
        $user = $this->createUser('valid@test.com');
        $token = $this->createToken($user, [ApiToken::SCOPE_ADMIN]);

        $client->request('GET', '/api/anecdotes', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/Anecdote',
            '@id' => '/api/anecdotes',
            '@type' => 'Collection',
        ]);
    }

    public function testGetterSetter(): void
    {
        $anecdote = new Anecdote();

        $anecdote->setTitre('Mon Anecdote');
        $this->assertEquals('Mon Anecdote', $anecdote->getTitre());

    }
}
