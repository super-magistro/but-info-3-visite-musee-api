<?php

namespace App\Controller;

use App\Service\JsonImportService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class ImportController extends AbstractController
{
    public function __construct(
        private readonly JsonImportService $jsonImportService
    )
    {
    }

    #[Route('/api/publications', name: 'api_import', methods: ['POST'])]
    public function __invoke(Request $request): JsonResponse
    {
        $slug = $request->query->get('slug');

        if (!$slug) {
            return new JsonResponse(['error' => 'Missing parameter: slug'], 400);
        }

        $content = $request->getContent();
        $body = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($body)) {
            return new JsonResponse(['error' => 'Invalid JSON body'], 400);
        }

        try {
            $this->jsonImportService->importFullJson($body, $slug);
        } catch (\Exception $e) {
            return new JsonResponse(['error' => $e->getMessage()], 500);
        }

        return new JsonResponse(['success' => 'The publication has been created'], 200);
    }
}
