<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class ApiUserController extends AppController
{
  #[Route('/api/user/getUser', name: 'app_api_get_current_user', options: [
    'security' => 'private',
  ], methods: ['GET'])]
  public function getCurrentUser(): JsonResponse
  {
    $user = $this->getUser();
    if ($user) {
      $json = $this->serializer->serialize($user, 'json', ['groups' => 'user_no_pass']);
      return $this->jsonSuccess(['user'=>$json],);
    } else {
      return $this->jsonNotFound('User');
    }
  }
}