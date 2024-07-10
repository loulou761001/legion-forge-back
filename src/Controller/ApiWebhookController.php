<?php

namespace App\Controller;

use App\Entity\User;
use Psr\Log\LoggerInterface;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ApiWebhookController extends AppController
{
  #[Route('/webhook/stripe', name: 'stripe_webhook', methods: ['POST'])]
  public function stripeWebhook(Request $request, LoggerInterface $logger): Response
  {
    $payload = $request->getContent();
    $sigHeader = $request->headers->get('Stripe-Signature');
    $endpointSecret = $_ENV['STRIPE_WEBHOOK_SECRET'];
    /** @var User $user */
    $user = $this->checkIfUserIsActive();

    try {
      $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);

      // Handle the event
      switch ($event['type']) {
        case 'customer.subscription.updated':
        case 'customer.subscription.created':
          $paymentIntent = $event['data']['object'];
          $logger->info('Payment succeeded for invoice ' . $paymentIntent['id']);

          // Then define and call a method to handle the successful payment intent.
          // handlePaymentIntentSucceeded($paymentIntent);
          break;
        case 'customer.subscription.deleted':
          $paymentIntent = $event['data']['object'];
          $logger->error('Payment failed for invoice ' . $paymentIntent['id']);
          // Then define and call a method to handle the failed payment intent.
          // handlePaymentIntentFailed($paymentIntent);
          break;
        // Add more cases as needed for different event types
        default:
          $logger->info('Received unknown event type ' . $event['type']);
      }

      return new Response('Webhook handled', Response::HTTP_OK);
    } catch (\UnexpectedValueException $e) {
      // Invalid payload
      return new Response('Invalid payload', Response::HTTP_BAD_REQUEST);
    } catch (SignatureVerificationException $e) {
      // Invalid signature
      return new Response('Invalid signature', Response::HTTP_BAD_REQUEST);
    }
  }
}