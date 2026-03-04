<?php

namespace App\Controller;

use App\Entity\ParcoursClassique;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\AsController;

#[AsController]
class infoParcoursScenariseController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {}

    public function __invoke(Request $request, ParcoursClassique $data): JsonResponse
    {
        $content = json_decode($request->getContent(), true);

        $nouvelleNote = $content['notation'] ?? null;
        $nouveauTemps = $content['temps'] ?? null;

        if ($nouvelleNote !== null) {
            $data->setNotation((int) $nouvelleNote);
        }

        if ($nouveauTemps !== null) {
            $data->setTemps((int) $nouveauTemps);
        }

        $this->entityManager->flush();

        return new JsonResponse([
            'notation' => $data->getNotation(),
            'nbNotation' => $data->getNbNotation(),
            'temps' => $data->getTemps(),
            'nbChrono' => $data->getNbChrono(),
        ]);
    }
}