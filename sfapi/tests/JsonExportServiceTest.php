<?php

namespace App\Tests;

use App\Entity\Oeuvre;
use App\Entity\Publication;
use App\Service\JsonExportService;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class JsonExportServiceTest extends KernelTestCase
{
    private $entityManager;
    private $service;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = static::getContainer()->get('doctrine')->getManager();
        $this->service = new JsonExportService($this->entityManager);
    }

    public function testGetFullJsonReturnsErrorOnNotFound(): void
    {
        $result = $this->service->getFullJson('non-existent-slug');
        $this->assertArrayHasKey('error', $result);
        $this->assertEquals("Museum for slug 'non-existent-slug' not found.", $result['error']);
    }

    public function testGetFullJsonSuccess(): void
    {
        $pub = new Publication();
        $pub->setSlug('test-museum')
            ->setIntitule('Le Louvre')
            ->setVersion('1.0')
            ->setCreateur('Admin')
            ->setDateCreation(new \DateTimeImmutable('2026-01-01 10:00:00'))
            ->setMetadonnees(['logo' => 'louvre.png']);

        if (method_exists($pub, 'setLegacyId')) { $pub->setLegacyId(50); }

        $oeuvre = new Oeuvre();
        $oeuvre->setNom('Mona Lisa')
            ->setDescription('Portrait')
            ->setPositionImmanquable(0)
            ->setPublication($pub);
        if (method_exists($oeuvre, 'setLegacyId')) { $oeuvre->setLegacyId(101); }

        $this->entityManager->persist($pub);
        $this->entityManager->persist($oeuvre);
        $this->entityManager->flush();

        $data = $this->service->getFullJson('test-museum');

        $this->assertEquals(50, $data['id']);
        $this->assertEquals('Le Louvre', $data['intitule']);
        $this->assertArrayHasKey('dateCreation', $data);
        $this->assertEquals(3, $data['dateCreation']['timezone_type']);

        $this->assertArrayHasKey('contenu', $data);
        $this->assertCount(1, $data['contenu']['immanquables']);
        $this->assertEquals('101', $data['contenu']['immanquables'][0]['idOeuvre']);

        $this->assertArrayHasKey('Fr', $data['contenu']);
        $this->assertEquals('Mona Lisa', $data['contenu']['Fr']['oeuvres'][0]['nom']);
    }
}
