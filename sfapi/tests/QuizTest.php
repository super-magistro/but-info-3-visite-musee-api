<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\Anecdote;
use App\Entity\ApiToken;
use App\Entity\Indice;
use App\Entity\Quiz;
use App\Entity\Reponse;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class QuizTest extends ApiTestCase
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

    public function testGetQuizAsUser(): void
    {
        $client = static::createClient();
        $user = $this->createUser('valid@test.com');
        $token = $this->createToken($user, [ApiToken::SCOPE_ADMIN]);

        $client->request('GET', '/api/quizzes', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/Quiz',
            '@id' => '/api/quizzes',
            '@type' => 'Collection',
        ]);
    }

    public function testQuizCollections(): void
    {
        $quiz = new Quiz();
        $indice = new Indice();
        $anecdote = new Anecdote();

        $indiceBonus = $this->createMock(Indice::class);
        $indiceBonus->method('getId')->willReturn(10);

        $reponse = $this->createMock(Reponse::class);
        $reponse->method('getId')->willReturn(20);

        $quiz->setTitre('Quiz Test')->setQuestion('Quelle est la capitale ?');
        $this->assertEquals('Quiz Test', $quiz->getTitre());
        $this->assertEquals('Quelle est la capitale ?', $quiz->getQuestion());

        $quiz->setIndice($indice);
        $this->assertSame($indice, $quiz->getIndice());

        $quiz->addIndicesBonus($indiceBonus);
        $this->assertCount(1, $quiz->getIndicesBonus());
        $this->assertEquals([10], $quiz->getIndicesBonusIds());

        $quiz->removeIndicesBonu($indiceBonus);
        $this->assertCount(0, $quiz->getIndicesBonus());

        $quiz->addReponse($reponse);
        $this->assertCount(1, $quiz->getReponses());
        $this->assertEquals([20], $quiz->getReponsesIds());

        $quiz->setAnecdote($anecdote);
        $this->assertSame($anecdote, $quiz->getAnecdote());
    }

    public function testAnecdoteRelation(): void
    {
        $quiz = new Quiz();
        $anecdote = $this->createMock(Anecdote::class);

        $quiz->setAnecdote($anecdote);
        $this->assertSame($anecdote, $quiz->getAnecdote());

        $quiz->setAnecdote(null);
        $this->assertNull($quiz->getAnecdote());
    }

    public function testRepositoryCount(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $repository = $container->get('doctrine')->getRepository(Quiz::class);

        $this->assertIsInt($repository->count([]));
    }
}
