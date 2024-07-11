<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Stripe\StripeClient;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class ApiStripeController extends AppController
{
    private UserRepository $userRepository;

    public function __construct(
        SerializerInterface $serializer,
        EntityManagerInterface $manager,
        UserRepository $userRepository
    ) {
        parent::__construct($serializer, $manager);
        $this->userRepository = $userRepository;
    }

    #[Route('/api/subscribe', name: 'api_subscribe', options: [
        'security' => 'private',
    ], methods: ['GET'])]
    public function subscribe(): JsonResponse
    {
        /** @var User $user */
        $user = $this->checkIfUserIsActive();

        $priceId = 'prod_QRve0QTEZ2Te80';
        $email = $user->getEmail();

        try {
            $stripe = new StripeClient($_ENV['STRIPE_SECRET_KEY']);
            $intent = $stripe->paymentIntents->create([
                'amount' => 1500,
                'currency' => 'usd',
            ]);
            return $this->jsonSuccess([
                'clientSecret' => $intent->client_secret,
            ]);
        } catch (\Error $e) {
            return $this->jsonBadRequest($e->getMessage());
        }
    }

    #[Route('/api/check_payment', name: 'api_check_payment', options: [
        'security' => 'private',
        'data' => [
            'paymentIntentId' => 'string',
        ],
    ], methods: ['POST'])]
    public function checkPayment(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $this->checkIfUserIsActive();
        $data = json_decode($request->getContent(), true);
        if (! isset($data['paymentIntentId'])) {
            return $this->jsonBadRequest('Missing Id');
        }

        try {
            $stripe = new StripeClient($_ENV['STRIPE_SECRET_KEY']);
            $paymentIntent = $stripe->paymentIntents->retrieve($data['paymentIntentId']);
            if ($paymentIntent->status === 'succeeded') {
                $user->addRole('ROLE_GAME_CREATOR');
                $this->userRepository->save($user, true);
                return $this->jsonSuccess(['message' => 'Role given', 'payment' => $paymentIntent]);
            }
            return $this->jsonUnauthorized('No successful payment');
        } catch (\Error $e) {
            return $this->jsonBadRequest($e->getMessage());
        }
    }
}
