<?php

namespace App\Controller;

use App\Service\JsonExportService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class ExportController extends AbstractController
{
    public function __construct(
        private JsonExportService $jsonExportService
    )
    {
    }

    #[Route('/api/export/legacy', name: 'api_export_legacy', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        $data = $this->jsonExportService->getFullJson();

        if (isset($data['error'])) {
            return new JsonResponse($data, 404);
        }

        return new JsonResponse($data);
    }
}
