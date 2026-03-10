<?php
namespace App\Controller;

use Aws\S3\S3Client;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class ApiMediaController extends AbstractController
{
    // Le '.+' est indispensable pour que Symfony accepte les "/" dans le chemin
    #[Route('/api/media/{path}', name: 'api_get_media', requirements: ['path' => '.+'], methods: ['GET'])]
    public function getMediaUrl(string $path): JsonResponse
    {
        // On instancie le client S3 manuellement ici avec les variables d'environnement
        $s3Client = new S3Client([
            'version'                 => 'latest',
            'region'                  => 'eu-west-1', // Requis par le SDK
            'endpoint'                => $_ENV['MINIO_ENDPOINT'],
            'use_path_style_endpoint' => true,
            'credentials'             => [
                'key'    => $_ENV['MINIO_ACCESS_KEY'],
                'secret' => $_ENV['MINIO_SECRET_KEY'],
            ],
        ]);

        $cmd = $s3Client->getCommand('GetObject', [
            'Bucket' => $_ENV['MINIO_BUCKET'],
            'Key'    => $path // Ex: 'data/images/freaky.jpg'
        ]);

        $request = $s3Client->createPresignedRequest($cmd, '+24 hour');
        $presignedUrl = (string) $request->getUri();

        return $this->json([
            'requested_path' => $path,
            'url'            => $presignedUrl
        ]);
    }
}
