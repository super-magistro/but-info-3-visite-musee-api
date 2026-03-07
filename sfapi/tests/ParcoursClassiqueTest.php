<?php

namespace App\Tests;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use App\Entity\ApiToken;
use App\Entity\ParcoursClassique;
use App\Entity\ParcoursClassiqueEtape;
use App\Entity\User;
use Zenstruck\Foundry\Test\ResetDatabase;

class ParcoursClassiqueTest extends ApiTestCase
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

        $client->request('GET', '/api/parcours_classiques', [
            'headers' => ['Authorization' => 'Bearer ' . $token->getToken()]
        ]);
        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            '@context' => '/api/contexts/ParcoursClassique',
            '@id' => '/api/parcours_classiques',
            '@type' => 'Collection',
        ]);
    }

    public function testParcoursEntity(): void
    {
        $parcours = new ParcoursClassique();

        $parcours->setTitre('Parcours des Chefs d\'œuvre')
            ->setDescription('Un résumé assez long')
            ->setDescriptionCourte('Un résumé court')
            ->setDuree('45 min')
            ->setParcoursSuggere('Parcours')
            ->setCadrePhoto('chemin/vers/cadrePhoto.png')
            ->setTags(['Famille', 'Animaux']);

        $this->assertEquals('Parcours des Chefs d\'œuvre', $parcours->getTitre());
        $this->assertEquals('Un résumé assez long', $parcours->getDescription());
        $this->assertEquals('Un résumé court', $parcours->getDescriptionCourte());
        $this->assertEquals('45 min', $parcours->getDuree());
        $this->assertEquals('Parcours', $parcours->getParcoursSuggere());
        $this->assertEquals('chemin/vers/cadrePhoto.png', $parcours->getCadrePhoto());
        $this->assertEquals(['Famille', 'Animaux'], $parcours->getTags());

        $imageData = ['url' => 'header.jpg', 'alt' => 'Vue du musée'];
        $parcours->setImagePrincipale($imageData);
        $this->assertEquals($imageData, $parcours->getImagePrincipale());

        $etape = $this->createMock(ParcoursClassiqueEtape::class);

        $parcours->addEtape($etape);
        $this->assertCount(1, $parcours->getEtapes());

        $parcours->addEtape($etape);
        $this->assertCount(1, $parcours->getEtapes());

        $etape->method('getParcours')->willReturn($parcours);
        $parcours->removeEtape($etape);
        $this->assertCount(0, $parcours->getEtapes());
    }

    public function testNotationLogic(): void
    {
        $parcours = new ParcoursClassique();

        $parcours->setNotation(5.0);
        $this->assertEquals(5.0, $parcours->getNotation());
        $this->assertEquals(1, $parcours->getNbNotation());

        $parcours->setNotation(3.0);
        $this->assertEquals(4.0, $parcours->getNotation());
        $this->assertEquals(2, $parcours->getNbNotation());

        $parcours->setNotation(1.0);
        $this->assertEquals(3.0, $parcours->getNotation());
        $this->assertEquals(3, $parcours->getNbNotation());

        $parcours->setNotation(1.0);
        $this->assertEquals(2.5, $parcours->getNotation());
        $this->assertEquals(4, $parcours->getNbNotation());

        $parcours->setNbNotation(8);
        $this->assertEquals(8, $parcours->getNbNotation());
    }

    public function testTempsLogic(): void
    {
        $parcours = new ParcoursClassique();

        $parcours->setTemps(30);
        $this->assertEquals(30, $parcours->getTemps());
        $this->assertEquals(1, $parcours->getNbChrono());

        $parcours->setTemps(60);
        $this->assertEquals(45, $parcours->getTemps());
        $this->assertEquals(2, $parcours->getNbChrono());

        $parcours->setNbChrono(6);
        $this->assertEquals(6, $parcours->getNbChrono());
    }

    public function testRepositoryCount(): void
    {
        self::bootKernel();
        $repo = static::getContainer()->get('doctrine')->getRepository(ParcoursClassique::class);
        $this->assertIsInt($repo->count([]));
    }
}
