<?php

declare(strict_types=1);

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Form;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\ConstraintViolationList;

class AppController extends AbstractController
{
    public function __construct(protected SerializerInterface $serializer, protected EntityManagerInterface $em)
    {
    }

    public function jsonBadRequest(string|array $errors): JsonResponse
    {
        return new JsonResponse(['status' => 'error', 'errors' => $errors], Response::HTTP_BAD_REQUEST);
    }

    public function jsonUnauthorized(string|array $errors): JsonResponse
    {
        return new JsonResponse(['status' => 'error', 'errors' => $errors], Response::HTTP_UNAUTHORIZED);
    }

    protected function jsonNotFound(string $name = 'entity'): JsonResponse
    {
        return new JsonResponse(
            ['status' => 404, 'message' => $name . ' not found'],
            Response::HTTP_NOT_FOUND
        );
    }

    protected function checkIfUserIsGameCreator(): ?UserInterface
    {
        $user = $this->checkIfUserIsActive();
        if (! in_array('ROLE_ADMIN', $user->getRoles()) && ! in_array('ROLE_GAME_CREATOR', $user->getRoles())) {
            $this->jsonUnauthorized('User is not a game creator.');
        }
        return $user;
    }

    protected function checkIfUserIsActive(): ?UserInterface
    {
        $user = $this->getUser();
        if (! $user || ! in_array('ROLE_ACTIVE', $user->getRoles()) || in_array('ROLE_BANNED', $user->getRoles())) {
            $this->jsonUnauthorized(in_array('ROLE_BANNED', $user->getRoles()) ? 'User is banned.' : 'User is not active.');
        }
        return $user;
    }

    protected function checkIfUserIsArmyCreator(): ?UserInterface
    {
        $user = $this->checkIfUserIsActive();
        if (! in_array('ROLE_ADMIN', $user->getRoles()) && ! in_array('ROLE_ARMY_CREATOR', $user->getRoles())) {
            $this->jsonUnauthorized('User is not an army creator.');
        }
        return $user;
    }

    protected function jsonSuccess(array|int|string|null $data = null, ?string $message = null, int $responseCode = Response::HTTP_OK): JsonResponse
    {
        $response = ['status' => 'success'];
        $response['data'] = gettype($data) === 'string' ? json_decode($data) : $data;
        if ($message) {
            $response['message'] = $message;
        }
        return new JsonResponse(
            $response,
            $responseCode,
        );
    }

    protected function getFormErrors(ConstraintViolationList $violations): array
    {
        $errors = [];
        foreach ($violations as $violation) {
            $errors[$violation->getPropertyPath()] = $violation->getMessage();
        }
        return [
            'status' => Response::HTTP_BAD_REQUEST,
            'success' => false,
            'violations' => $errors,
        ];
    }

    protected function getFormErrorsFormType($form): array
    {
        $errors = [];
        // Global
        foreach ($form->getErrors(true) as $error) {
            $errors[$form->getName()][] = $error->getMessage();
        }
        // Fields
        foreach ($form as $child/** @var Form $child */) {
            if (! $child->isValid()) {
                foreach ($child->getErrors() as $error) {
                    $errors[$child->getName()] = $error->getMessage();
                }
            }
        }
        return $errors;
    }

    protected function getIdNumberFromString($idString): int
    {
        $idExploded = explode('/', $idString);
        return intval(end($idExploded));
    }
}
