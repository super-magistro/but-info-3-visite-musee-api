<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\ApiToken;
use App\Entity\Contenu;
use App\Entity\Indice;
use App\Entity\Quiz;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class IndiceTest extends ApiTestCase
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

    public function testGetIndicesRequiresAuthentication(): void
    {
        static::createClient()->request('GET', '/api/indices');
        $this->assertResponseStatusCodeSame(401);
    }

    public function testGetIndicesAsUser(): void
    {
        $client = static::createClient();
        $user = $this->createUser('valid@test.com');
        $token = $this->createToken($user, [ApiToken::SCOPE_ADMIN]);

        $client->request('GET', '/api/indices', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/Indice',
            '@id' => '/api/indices',
            '@type' => 'Collection',
        ]);
    }

    public function testIndicePropertiesAndGetters(): void
    {
        $indice = new Indice();

        $indice->setTitre('Indice de la fontaine');
        $this->assertEquals('Indice de la fontaine', $indice->getTitre());

        $this->assertNull($indice->getId());
        $this->assertNull($indice->getContenuId());

        $contenu = $this->createMock(Contenu::class);
        $contenu->method('getId')->willReturn(123);

        $indice->setContenu($contenu);
        $this->assertSame($contenu, $indice->getContenu());
        $this->assertEquals(123, $indice->getContenuId());

        $quiz = $this->createMock(Quiz::class);
        $indice->setQuiz($quiz);
        $this->assertSame($quiz, $indice->getQuiz());

        $this->assertNull($indice->getId());
    }

    public function testRepositoryCount(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(Indice::class);

        $this->assertIsInt($repo->count([]));
    }
}
