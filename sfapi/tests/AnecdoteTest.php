<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\Anecdote;
use App\Entity\ApiToken;
use App\Entity\Contenu;
use App\Entity\Quiz;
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
        $contenu = new Contenu();
        $anecdoteSuivante = new Anecdote();
        $quiz = new Quiz();

        $anecdote->setTitre('Mon Anecdote');
        $this->assertEquals('Mon Anecdote', $anecdote->getTitre());

        $anecdote->setPremierContenu($contenu);
        $this->assertSame($contenu, $anecdote->getPremierContenu());

        $anecdote->setAnecdoteSuivante($anecdoteSuivante);
        $this->assertSame($anecdoteSuivante, $anecdote->getAnecdoteSuivante());

        $anecdote->setQuiz($quiz);
        $this->assertSame($quiz, $anecdote->getQuiz());

        $this->assertNull($anecdote->getPremierContenuId());

        $anecdote1 = new Anecdote();
        $anecdote2 = $this->createMock(Anecdote::class);
        $anecdote2->method('getId')->willReturn(2);
        $quiz1 = $this->createMock(Quiz::class);
        $quiz1->method('getId')->willReturn(1);

        $this->assertNull($anecdote1->getId());
        $this->assertEquals(2, $anecdote2->getId());
        $anecdote1->setAnecdoteSuivante($anecdote2);
        $this->assertEquals(2, $anecdote1->getAnecdoteSuivanteId());
        $anecdote1->setQuiz($quiz1);
        $this->assertEquals(1, $anecdote1->getQuizId());
    }
}
