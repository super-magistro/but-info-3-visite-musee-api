<?php

namespace App\Tests;

use App\Entity\Decoupe;
use App\Entity\Oeuvre;
use App\Entity\Publication;
use App\Entity\Quiz;
use App\Service\JsonExportService;
use App\Service\JsonImportService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;

class ImportJsonCommandTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;
    private JsonImportService $jsonImportService;
    private $jsonExportServiceMock;


    public function testExecuteImport(): void
    {
        $kernel = self::bootKernel();
        $application = new Application($kernel);
        $projectDir = $kernel->getProjectDir();
        $testJson = [
            'id' => 10,
            'version' => '1.0',
            'intitule' => 'Musée Test',
            'createur' => 'Unit Test',
            'dateCreation' => ['date' => '2026-01-01 00:00:00', 'timezone' => 'Europe/Paris'],
            'metadonnees' => [],
            'contenu' => [
                'decoupes' => [['id' => '1', 'nom' => 'RDC', 'niveau' => '0', 'defaut' => true]],
                'salles' => [['id' => 's1', 'nom' => 'Grande Galerie', 'decoupe' => '1']],
                'immanquables' => [],
                'balises' => [],
                'Fr' => [
                    'oeuvres' => [[
                        'id' => 'o1', 'nom' => 'Monolithe', 'description' => '...',
                        'date' => '2026', 'localisation' => 'A1', 'auteur' => 'Inconnu',
                        'urlQrCode' => '', 'salle' => 's1', 'anecdotesHorsParcours' => []
                    ]],
                    'parcours' => []
                ]
            ]
        ];
        file_put_contents($projectDir . '/test_import.json', json_encode($testJson));

        $command = $application->find('app:import-json');
        $commandTester = new CommandTester($command);
        $commandTester->execute([
            'filename' => 'test_import.json',
            'slug' => 'musee-test',
        ]);

        $commandTester->assertCommandIsSuccessful();

        $em = $kernel->getContainer()->get('doctrine')->getManager();
        $pub = $em->getRepository(Publication::class)->findOneBy(['slug' => 'musee-test']);

        $this->assertNotNull($pub);
        $this->assertEquals('Musée Test', $pub->getIntitule());

        $oeuvre = $em->getRepository(Oeuvre::class)->findOneBy(['legacyId' => 'o1']);
        $this->assertNotNull($oeuvre);
        $this->assertEquals('Monolithe', $oeuvre->getNom());
        $this->assertEquals('Grande Galerie', $oeuvre->getSalle()->getNom());

        unlink($projectDir . '/test_import.json');
    }

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = self::getContainer()->get(EntityManagerInterface::class);

        $this->jsonExportServiceMock = $this->createMock(JsonExportService::class);

        $this->jsonImportService = new JsonImportService(
            $this->entityManager,
            $this->jsonExportServiceMock
        );
    }

    public function testImportFullJsonCreatesAllEntities(): void
    {
        $data = $this->getMockData();
        $slug = 'test-publication';

        $this->jsonImportService->importFullJson($data, $slug);

        $pub = $this->entityManager->getRepository(Publication::class)->findOneBy(['slug' => $slug]);
        $this->assertNotNull($pub);
        $this->assertEquals('123', $pub->getLegacyId());
        $this->assertEquals('Titre Test', $pub->getIntitule());

        $decoupes = $this->entityManager->getRepository(Decoupe::class)->findBy(['publication' => $pub]);
        $this->assertCount(1, $decoupes);
        $this->assertEquals('Étage 1', $decoupes[0]->getNom());

        $oeuvre = $this->entityManager->getRepository(Oeuvre::class)->findOneBy(['nom' => 'La Joconde']);
        $this->assertNotNull($oeuvre);
        $this->assertNotNull($oeuvre->getSalle());
        $this->assertEquals('Salle 101', $oeuvre->getSalle()->getNom());

        $quiz = $this->entityManager->getRepository(Quiz::class)->findOneBy(['titre' => 'Quiz Art']);
        $this->assertNotNull($quiz);
    }

    public function testCopyFromLegacyIdThrowsExceptionIfNotFound(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Source publication with legacyId '999' not found.");

        $this->jsonImportService->copyFromLegacyId([], 'new-slug', 999);
    }

    private function getMockData(): array
    {
        return [
            'id' => 123,
            'version' => '1.0',
            'intitule' => 'Titre Test',
            'createur' => 'Admin',
            'dateCreation' => ['date' => '2023-01-01 10:00:00', 'timezone' => 'UTC'],
            'metadonnees' => [],
            'contenu' => [
                'decoupes' => [
                    ['id' => 1, 'nom' => 'Étage 1', 'niveau' => 1, 'defaut' => true]
                ],
                'salles' => [
                    ['id' => 10, 'nom' => 'Salle 101', 'decoupe' => 1]
                ],
                'immanquables' => [],
                'balises' => [],
                'Fr' => [
                    'oeuvres' => [
                        [
                            'id' => 50,
                            'nom' => 'La Joconde',
                            'description' => 'Un portrait',
                            'date' => '1503',
                            'localisation' => 'Louvre',
                            'auteur' => 'Da Vinci',
                            'urlQrCode' => 'http://qr.it',
                            'salle' => 10,
                            'anecdotesHorsParcours' => []
                        ]
                    ],
                    'parcours' => [],
                    'parcoursScenarise' => [
                        [
                            'id' => 500,
                            'titre' => 'Aventure',
                            'description' => 'Desc',
                            'descriptionCourte' => 'Desc courte',
                            'duree' => '1h',
                            'imagePrincipale' => [],
                            'questions' => [
                                'dialogues_par_oeuvre' => [
                                    '50' => [
                                        'quiz' => [
                                            'titre' => 'Quiz Art',
                                            'question' => 'Qui est-ce ?',
                                            'reponses' => [
                                                ['titre' => 'Léo', 'bonne_reponse' => true]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            'oeuvres' => []
                        ]
                    ]
                ]
            ]
        ];
    }
}
