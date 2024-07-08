<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class ApiUserController extends AppController
{
    private UserRepository $userRepository;
    public function __construct(
        SerializerInterface $serializer,
        EntityManagerInterface $manager,
        UserRepository $userRepository,
    ) {
        parent::__construct($serializer, $manager);
        $this->userRepository = $userRepository;
    }

    #[Route('/api/user/getUser', name: 'app_api_get_current_user', options: [
        'security' => 'private',
    ], methods: ['GET'])]
    public function getCurrentUser(): JsonResponse
    {
        $user = $this->getUser();
        if ($user) {
            $json = $this->serializer->serialize($user, 'json', ['groups' => 'user_no_pass']);
            return $this->jsonSuccess($json);
        }
        return $this->jsonNotFound('User');
    }

    #[Route('/api/user/edit_user', name: 'app_api_edit_current_user', options: [
        'security' => 'private',
    ], methods: ['PUT'])]
    public function editCurrentUser(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();
        if ($user) {
            if (in_array('ROLE_BANNED', $user->getRoles()) || ! in_array('ROLE_ACTIVE', $user->getRoles())) {
                return $this->jsonUnauthorized('User is not authorized');
            }
            $data = json_decode($request->getContent(), true);
            if (isset($data['username'])) {
                $user->setUsername($data['username']);
            }
            if (isset($data['email'])) {
                $user->setEmail($data['email']);
            }
            $this->userRepository->save($user, true);
            return $this->jsonSuccess([
                'username' => $user->getUsername(),
                'email' => $user->getEmail(),
            ]);
        }
        return $this->jsonNotFound('User');
    }
}
