<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\Indice;
use App\Entity\Oeuvre;
use App\Entity\Quiz;
use App\Entity\Reponse;

class QuizTest extends ApiTestCase
{
    private function getQuiz(): Quiz
    {
        return new Quiz();
    }

    public function testInitialState(): void
    {
        $quiz = $this->getQuiz();
        $this->assertNull($quiz->getId());
        $this->assertInstanceOf(\Doctrine\Common\Collections\Collection::class, $quiz->getIndicesBonus());
        $this->assertInstanceOf(\Doctrine\Common\Collections\Collection::class, $quiz->getReponses());
    }

    public function testGetAndSetTitre(): void
    {
        $quiz = $this->getQuiz();
        $value = "Mon Quiz Culturel";
        $this->assertSame($quiz, $quiz->setTitre($value));
        $this->assertEquals($value, $quiz->getTitre());
    }

    public function testGetAndSetQuestion(): void
    {
        $quiz = $this->getQuiz();
        $value = "Quelle est la capitale de la France ?";
        $this->assertSame($quiz, $quiz->setQuestion($value));
        $this->assertEquals($value, $quiz->getQuestion());
    }

    public function testIndiceRelation(): void
    {
        $quiz = $this->getQuiz();
        $indice = new Indice();

        $quiz->setIndice($indice);
        $this->assertSame($indice, $quiz->getIndice());

        $quiz->setIndice(null);
        $this->assertNull($quiz->getIndice());
    }

    public function testIndicesBonusCollection(): void
    {
        $quiz = $this->getQuiz();
        $indice = new Indice();

        $quiz->addIndicesBonus($indice);
        $this->assertTrue($quiz->getIndicesBonus()->contains($indice));
        $this->assertSame($quiz, $indice->getQuiz());

        $quiz->addIndicesBonus($indice);
        $this->assertCount(1, $quiz->getIndicesBonus());

        $quiz->removeIndicesBonus($indice);
        $this->assertFalse($quiz->getIndicesBonus()->contains($indice));
        $this->assertNull($indice->getQuiz());
    }

    public function testReponsesCollection(): void
    {
        $quiz = $this->getQuiz();
        $reponse = $this->createMock(Reponse::class);

        $reponse->expects($this->exactly(2))->method('setQuiz');
        $reponse->method('getQuiz')->willReturn($quiz);

        $quiz->addReponse($reponse);
        $this->assertTrue($quiz->getReponses()->contains($reponse));

        $quiz->removeReponse($reponse);
        $this->assertFalse($quiz->getReponses()->contains($reponse));
    }

    public function testOeuvreRelation(): void
    {
        $quiz = $this->getQuiz();
        $oeuvre = $this->createMock(Oeuvre::class);

        $quiz->setOeuvre($oeuvre);
        $this->assertSame($oeuvre, $quiz->getOeuvre());
    }

    public function testRepositoryCount(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(Quiz::class);
        $this->assertIsInt($repo->count([]));
    }
}
