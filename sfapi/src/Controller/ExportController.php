<?php

namespace App\Controller;

use App\Service\JsonExportService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class ExportController extends AbstractController
{
    public function __construct(
        private JsonExportService $jsonExportService
    )
    {
    }

    #[Route('/api/export/legacy', name: 'api_export_legacy', methods: ['GET'])]
    public function __invoke(Request $request): JsonResponse
    {
        $slug = $request->query->get('slug');

        if (!$slug) {
            return new JsonResponse(['error' => 'Missing parameter: slug'], 400);
        }

        $data = $this->jsonExportService->getFullJson($slug);

        if (isset($data['error'])) {
            return new JsonResponse($data, 404);
        }

        return new JsonResponse($data);
    }
}
