<?php

declare(strict_types=1);

namespace App\Controller\Auth;

use App\Controller\AppController;
use App\Entity\User;
use App\Form\Auth\ApiRegisterFormType;
use App\Form\Auth\ApiSettingPasswordFormType;
use App\Repository\UserRepository;
use App\Service\Auth\GenerateSendToken;
use App\Service\Auth\PasswordSetter;
use App\Service\Mailer\SendPasswordToken\SendPasswordToken;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class ApiRegisterController extends AppController
{
    public PasswordSetter $passwordSetter;
    public SendPasswordToken $setPasswordToken;
    public GenerateSendToken $generateSendToken;

    public function __construct(
        SerializerInterface $serializer,
        EntityManagerInterface $manager,
        PasswordSetter $passwordSetter,
        SendPasswordToken $setPasswordToken,
        GenerateSendToken $generateSendToken
    ) {
        parent::__construct($serializer, $manager);
        $this->passwordSetter = $passwordSetter;
        $this->setPasswordToken = $setPasswordToken;
        $this->generateSendToken = $generateSendToken;
    }

    #[Route('/api/auth/register', name: 'app_api_register', options: [
        'security' => 'public',
        'data' => [
            'email' => 'string',
            'username' => 'string',
            'eulaAgreement' => 'boolean',
        ],
    ], methods: ['POST'])]
    public function register(Request $request): JsonResponse
    {
        $user = new User();
        $form = $this->createForm(ApiRegisterFormType::class, $user);
        $formData = json_decode($request->getContent(), true);
        $form->submit($formData);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->generateSendToken->generateSend($user);
            return $this->jsonSuccess(null, 'User created', Response::HTTP_CREATED);
        }
        $errors = $this->getFormErrorsFormType($form);
        return $this->jsonBadRequest($errors);
    }

    #[Route('/api/auth/check_token/', name: 'app_api_check_token', options: [
        'security' => 'public',
        'data' => [
            'email' => 'string',
            'token' => 'string',
        ],
    ], methods: ['POST'])]
    public function checkToken(Request $request, UserRepository $userRepository): JsonResponse
    {
        $formData = json_decode($request->getContent(), true);
        if (! isset($formData['email']) || ! isset($formData['token'])) {
            return $this->jsonBadRequest('Missing data');
        }
        $user = $userRepository->findOneBy(['token' => $formData['token'], 'email' => $formData['email']]);
        if (! $user) {
            return $this->jsonNotFound('User');
        }
        if ($user->checkTokenValidity()) {
            return $this->jsonSuccess(['userId' => $user->getId()], 'Valid token');
        }
        return $this->jsonBadRequest('Expired token');
    }

    #[Route('/api/auth/set_password/', name: 'app_api_set_password', options: [
        'security' => 'public',
        'data' => [
            'email' => 'string',
            'token' => 'string',
            'plainPassword' => 'string',
            'userId' => 'int',
        ],
    ], methods: ['POST'])]
    public function setPassword(Request $request, UserRepository $userRepository, UserPasswordHasherInterface $hasher): JsonResponse
    {
        $formData = json_decode($request->getContent(), true);
        if (! isset($formData['email']) || ! isset($formData['token']) || ! isset($formData['userId']) || ! isset($formData['plainPassword'])) {
            return $this->jsonBadRequest('Missing data');
        }
        $user = $userRepository->findOneBy(['token' => $formData['token'], 'email' => $formData['email'], 'id' => $formData['userId']]);
        if (! $user) {
            return $this->jsonNotFound('User');
        }
        $form = $this->createForm(ApiSettingPasswordFormType::class, $user);
        $form->submit($formData);
        if ($form->isSubmitted() && $form->isValid()) {
            $this->passwordSetter->passwordSetter($formData, $user);
            return $this->jsonSuccess(null, 'Password set');
        }
        $errors = $this->getFormErrorsFormType($form);
        return $this->jsonBadRequest($errors);
    }

    #[Route('/api/auth/check_reset_email/', name: 'app_api_check_reset_email', options: [
        'security' => 'public',
        'data' => [
            'email' => 'string',
        ],
    ], methods: ['POST'])]
    public function checkResetEmail(Request $request, UserRepository $userRepository): JsonResponse
    {
        $formData = json_decode($request->getContent(), true);
        if (! isset($formData['email'])) {
            return $this->jsonBadRequest('Missing data');
        }
        $user = $userRepository->findOneBy(['email' => $formData['email']]);
        if (! $user) {
            return $this->jsonNotFound('User');
        }
        $isActive = in_array('ROLE_ACTIVE', $user->getRoles());
        $this->generateSendToken->generateSend($user, $isActive);
        return $this->jsonSuccess(['isActive' => $isActive]);
    }
}
