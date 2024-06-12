<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Form;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\ConstraintViolationList;

class AppController extends AbstractController
{

  public function __construct(protected SerializerInterface $serializer, protected EntityManagerInterface $em)
  {

  }

  protected function jsonNotFound(string $name = 'entity'): JsonResponse
  {
    return new JsonResponse(
      ['status' => 404, 'message' => $name . ' not found'],
      Response::HTTP_NOT_FOUND
    );
  }

  public function jsonBadRequest(string|array $errors): JsonResponse
  {
    return new JsonResponse(['status' => 'error', 'errors' => $errors], Response::HTTP_BAD_REQUEST);
  }

  public function jsonUnauthorized(string|array $errors): JsonResponse
  {
    return new JsonResponse(['status' => 'error', 'errors' => $errors], Response::HTTP_UNAUTHORIZED);
  }

  protected function jsonSuccess(array|int|string $data = null, string $message = null, int $responseCode = Response::HTTP_OK): JsonResponse
  {
    $response = ['status' => 'success'];
    if ($data) {
      $response['data'] = gettype($data) === 'string' ? json_decode($data) : $data;
    }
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
    $errors = array();
    foreach ($violations as $violation) {
      $errors[$violation->getPropertyPath()] = $violation->getMessage();
    }
    $data = array(
      'status' => Response::HTTP_BAD_REQUEST,
      'success' => false,
      'violations' => $errors,
    );
    return $data;
  }

  protected function getFormErrorsFormType($form): array
  {
    $errors = array();
    // Global
    foreach ($form->getErrors() as $error) {
      $errors[$form->getName()][] = $error->getMessage();
    }
    // Fields
    foreach ($form as $child/** @var Form $child */) {
      if (!$child->isValid()) {
        foreach ($child->getErrors() as $error) {
          $errors[$child->getName()] = $error->getMessage();
        }
      }
    }
    return $errors;
  }
}