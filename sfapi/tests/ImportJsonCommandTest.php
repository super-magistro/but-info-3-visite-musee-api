<?php

namespace App\Tests;

use App\Entity\Oeuvre;
use App\Entity\Publication;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;

class ImportJsonCommandTest extends KernelTestCase
{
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
        $this->assertStringContainsString('completed successfully', $commandTester->getDisplay());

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
}
