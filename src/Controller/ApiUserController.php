<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\User;
use App\Form\ApiRegisterFormType;
use App\Repository\CategoryRepository;
use App\Repository\UserRepository;
use App\Service\Search\CategorySearch;
use Symfony\Component\DependencyInjection\Tests\Compiler\J;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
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

  #[Route('/api/user/register', name: 'app_api_register', options: [
    'security' => 'private',
  ], methods: ['POST'])]
  public function register(Request $request): JsonResponse
  {
    $user = new User();
    $form = $this->createForm(ApiRegisterFormType::class, $user);
    $formData = json_decode($request->getContent(), true);
    $form->submit($formData);
    if ($form->isSubmitted() && $form->isValid()) {
      $user->generateToken("0123456789",6, false);
      $this->em->persist($user);
      $this->em->flush();
      return $this->jsonSuccess(null,"User created", Response::HTTP_CREATED);
    } else {
      $errors = $this->getFormErrorsFormType($form);
      return $this->jsonBadRequest($errors);
    }
  }

  #[Route('/api/user/check_token/', name: 'app_api_check_token', options: [
    'security' => 'private',
  ], methods: ['POST'])]
  public function checkToken(Request $request, UserRepository $userRepository): JsonResponse
  {
    $formData = json_decode($request->getContent(), true);
    if (!isset($formData['email']) || !isset($formData['token'])) {
      return $this->jsonBadRequest("Missing data");
    }
    $user = $userRepository->findOneBy(['token'=>$formData['token'],'email'=>$formData['email']]);
    if (!$user) {
      return $this->jsonNotFound("User");
    }
    if ($user->checkTokenValidity()) {
      return $this->jsonSuccess(['user'=>$user->getUsername()], "Valid token");
//      return $this->json(['status' => 'success'], Response::HTTP_OK);
    }
    return $this->jsonBadRequest("Expired token");
  }
}