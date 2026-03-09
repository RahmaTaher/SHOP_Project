<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Annotation\Route;

class FaviconController
{
    #[Route('/favicon.ico', name: 'app_favicon')]
    public function __invoke(): Response
    {
        $path = \dirname(__DIR__, 2) . '/public/favicon.ico';

        if (is_file($path)) {
            $response = new BinaryFileResponse($path);
            $response->setContentDisposition(ResponseHeaderBag::DISPOSITION_INLINE, 'favicon.ico');
            return $response;
        }

        return new Response('', Response::HTTP_NO_CONTENT, ['Content-Type' => 'image/x-icon']);
    }
}
