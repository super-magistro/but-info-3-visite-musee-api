<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\ApiToken;
use App\Entity\Indice;
use App\Entity\Quiz;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class IndiceTest extends ApiTestCase
{
    use ResetDatabase;

    protected static ?bool $alwaysBootKernel = false;

    public function testGetIndicesAsUser(): void
    {
        $client = static::createClient();

        $client->request('GET', '/api/indices');
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/Indice',
            '@id' => '/api/indices',
            '@type' => 'Collection',
        ]);
    }

    public function testGetAndSetTitre(): void
    {
        $indice = new Indice();
        $titre = "Ceci est un indice précieux";

        $this->assertSame($indice, $indice->setTitre($titre));
        $this->assertEquals($titre, $indice->getTitre());
    }

    public function testGetAndSetQuiz(): void
    {
        $indice = new Indice();
        $quiz = $this->createMock(Quiz::class);

        $this->assertSame($indice, $indice->setQuiz($quiz));
        $this->assertSame($quiz, $indice->getQuiz());

        $indice->setQuiz(null);
        $this->assertNull($indice->getQuiz());
    }

    public function testGetIdDefaultIsNull(): void
    {
        $indice = new Indice();
        $this->assertNull($indice->getId());
    }

    public function testRepositoryCount(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(Indice::class);
        $this->assertIsInt($repo->count([]));
    }
}
