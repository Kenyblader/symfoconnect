<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class LoginController extends AbstractController
{
    #[Route('/api/auths', name: 'api_auth', methods: ['POST'])]
    public function login(): JsonResponse
    {
        // Cette méthode est interceptée par LexikJWT
        // Elle ne sera jamais exécutée directement
        return $this->json(['message' => 'missing credentials'], 401);
    }
}