<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

#[Route('/api/{path}')]
class GatewayController extends AbstractController
{
    public function __invoke(
        Request             $request,
        string              $path,
        HttpClientInterface $httpClient,
    ): Response
    {
        $request = $httpClient->request(Request::METHOD_GET, 'http://localhost:8000/' . $path);

        return new Response(
            $request->getContent(),
            $request->getStatusCode(),
            $request->getHeaders()
        );
    }
}
