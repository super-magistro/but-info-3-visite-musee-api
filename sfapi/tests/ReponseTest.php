<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\Quiz;
use App\Entity\Reponse;

class ReponseTest extends ApiTestCase
{
    private function getReponse(): Reponse
    {
        return new Reponse();
    }

    public function testInitialState(): void
    {
        $reponse = $this->getReponse();
        $this->assertNull($reponse->getId());
        $this->assertNull($reponse->getTitre());
        $this->assertNull($reponse->isBonneReponse());
        $this->assertNull($reponse->getQuiz());
    }

    public function testGetAndSetTitre(): void
    {
        $reponse = $this->getReponse();
        $titre = "La réponse D";

        $this->assertSame($reponse, $reponse->setTitre($titre));
        $this->assertEquals($titre, $reponse->getTitre());
    }

    public function testIsAndSetBonneReponse(): void
    {
        $reponse = $this->getReponse();

        // Test vrai
        $reponse->setBonneReponse(true);
        $this->assertTrue($reponse->isBonneReponse());

        // Test faux
        $reponse->setBonneReponse(false);
        $this->assertFalse($reponse->isBonneReponse());
    }

    public function testGetAndSetQuiz(): void
    {
        $reponse = $this->getReponse();
        $quiz = $this->createMock(Quiz::class);

        $this->assertSame($reponse, $reponse->setQuiz($quiz));
        $this->assertSame($quiz, $reponse->getQuiz());
    }

    public function testRepositoryCount(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(Reponse::class);
        $this->assertIsInt($repo->count([]));
    }
}
