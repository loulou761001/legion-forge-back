<?php

namespace App\Controller\Auth;

use App\Controller\AppController;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

class ApiLoginController extends AppController
{
  #[Route('/api/auth/login', name: 'api_login', methods: ['POST'])]
  public function index(#[CurrentUser] ?User $user): JsonResponse
  {
//    managed in security yaml
  }
}
