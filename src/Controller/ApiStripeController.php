<?php

namespace App\Controller;

use App\Entity\User;
use App\Service\Stripe\StripeService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class ApiStripeController extends AppController
{
  private StripeService $stripeService;

  public function __construct(
    SerializerInterface    $serializer,
    EntityManagerInterface $manager,
    StripeService          $stripeService
  )
  {
    parent::__construct($serializer, $manager);
    $this->stripeService = $stripeService;
  }

  #[Route('/api/subscribe', name: 'api_subscribe', options: [
    'security' => 'private',
    'data' => [
      'paymentMethodId' => 'string',
    ],
  ], methods: ['POST'])]
  public function subscribe(Request $request): JsonResponse
  {
    $data = json_decode($request->getContent(), true);
    if (!isset($data['paymentMethodId'])) {
      return $this->jsonBadRequest('Missing data');
    }
    /** @var User $user */
    $user = $this->checkIfUserIsActive();

    $paymentMethodId = $data['paymentMethodId'];
    $priceId = "prod_QRtxuGrXxVnd44";
    $email = $user->getEmail();

    try {
      $customer = $this->stripeService->createCustomer($email, $paymentMethodId);
      $subscription = $this->stripeService->createSubscription($customer->id, $priceId);

      return $this->jsonSuccess([
        'subscriptionId' => $subscription->id,
        'clientSecret' => $subscription->latest_invoice->payment_intent->client_secret,
      ]);
    } catch (\Error $e) {
      return $this->jsonBadRequest($e->getMessage());
    }

  }

}
