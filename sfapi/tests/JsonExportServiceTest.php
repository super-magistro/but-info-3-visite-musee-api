<?php

namespace App\Tests;

use App\Entity\Anecdote;
use App\Entity\Balise;
use App\Entity\Decoupe;
use App\Entity\Oeuvre;
use App\Entity\ParcoursClassique;
use App\Entity\ParcoursClassiqueEtape;
use App\Entity\Publication;
use App\Entity\Salle;
use App\Service\JsonExportService;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Zenstruck\Foundry\Test\ResetDatabase;

class JsonExportServiceTest extends KernelTestCase
{
    use ResetDatabase;
    private $em;
    private $service;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->em = static::getContainer()->get('doctrine')->getManager();
        $this->service = new JsonExportService($this->em);
    }

    public function testGetFullJsonCompleteCoverage(): void
    {
        $pub = new Publication();
        $pub->setSlug('louvre')->setIntitule('Louvre')->setVersion('1')->setCreateur('Unit')
            ->setDateCreation(new \DateTimeImmutable())->setMetadonnees([])->setLegacyId(10);
        $this->em->persist($pub);

        $decoupe = new Decoupe();
        $decoupe->setNom('RDC')->setNiveau('0')->setDefaut(true)->setLegacyId(1)->setPublication($pub);
        $this->em->persist($decoupe);

        $salle = new Salle();
        $salle->setNom('Salle 1')->setLegacyId(101)->setDecoupe($decoupe)->setPublication($pub);
        $this->em->persist($salle);

        $oeuvre = new Oeuvre();
        $oeuvre->setNom('Joconde')->setLegacyId(201)->setPublication($pub)->setSalle($salle)->setDescription("Description")
            ->setPositionImmanquable(1)->setImages(['imageOeuvre' => 'joconde.jpg']);
        $this->em->persist($oeuvre);

        $anecdote = new Anecdote();
        $anecdote->setTitre('Sourire')->setLegacyId(301)->setOeuvre($oeuvre)->setItemsContenu(['txt' => '...']);
        $oeuvre->addAnecdote($anecdote);
        $this->em->persist($anecdote);

        $balise = new Balise();
        $balise->setMajor(1)->setMinor(2)->setLatUser("0.1")->setLongUser("0.2")
            ->setLegacyId(401)->setPublication($pub)->setSalle($salle);
        $balise->addOeuvre($oeuvre);
        $this->em->persist($balise);

        $parcours = new ParcoursClassique();
        $parcours->setTitre('Best of')->setLegacyId(501)->setPublication($pub)
            ->setDescriptionCourte('...')->setImagePrincipale([]);
        $this->em->persist($parcours);

        $etape = new ParcoursClassiqueEtape();
        $etape->setParcours($parcours)->setOeuvre($oeuvre)->setPosition(1);
        $this->em->persist($etape);

        $this->em->flush();

        $result = $this->service->getFullJson('louvre');

        $this->assertArrayHasKey('contenu', $result);
        $contenu = $result['contenu'];

        $this->assertCount(1, $contenu['decoupes']);
        $this->assertCount(1, $contenu['salles']);
        $this->assertCount(1, $contenu['balises']);
        $this->assertCount(1, $contenu['immanquables']);
        $this->assertCount(1, $contenu['Fr']['oeuvres']);
        $this->assertCount(1, $contenu['Fr']['parcours']);

        $this->assertEquals('Sourire', $contenu['Fr']['oeuvres'][0]['anecdotesHorsParcours'][0]['titre']);
    }
}
