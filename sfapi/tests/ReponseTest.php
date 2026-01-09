<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\ApiToken;
use App\Entity\Quiz;
use App\Entity\Reponse;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class ReponseTest extends ApiTestCase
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

    public function testGetReponsesRequiresAuthentication(): void
    {
        static::createClient()->request('GET', '/api/reponses');
        $this->assertResponseStatusCodeSame(401);
    }

    public function testGetReponsesAsUser(): void
    {
        $client = static::createClient();
        $user = $this->createUser('valid@test.com');
        $token = $this->createToken($user, [ApiToken::SCOPE_ADMIN]);

        $client->request('GET', '/api/reponses', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/Reponse',
            '@id' => '/api/reponses',
            '@type' => 'Collection',
        ]);
    }

    public function testReponseEntity(): void
    {
        $reponse = new Reponse();
        $quiz = $this->createMock(Quiz::class);

        $reponse->setTitre('La réponse A');
        $this->assertEquals('La réponse A', $reponse->getTitre());

        $reponse->setBonneReponse(true);
        $this->assertTrue($reponse->isBonneReponse());

        $reponse->setBonneReponse(false);
        $this->assertFalse($reponse->isBonneReponse());

        $reponse->setQuiz($quiz);
        $this->assertSame($quiz, $reponse->getQuiz());

        $this->assertNull($reponse->getId());
    }

    public function testRepositoryCount(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(Reponse::class);

        $this->assertIsInt($repo->count([]));
    }
}
