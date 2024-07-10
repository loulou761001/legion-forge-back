<?php

declare(strict_types=1);

namespace App\Service\Stripe;

use Stripe\Customer;
use Stripe\Exception\ApiErrorException;
use Stripe\Stripe;
use Stripe\Subscription;

class StripeService
{
    public function __construct()
    {
        Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);
    }

    /**
     * @throws ApiErrorException
     */
    public function createCustomer(string $email, string $paymentMethodId): Customer
    {
        return Customer::create([
            'email' => $email,
            'payment_method' => $paymentMethodId,
            'invoice_settings' => [
                'default_payment_method' => $paymentMethodId,
            ],
        ]);
    }

    public function createSubscription(string $customerId, string $priceId): Subscription
    {
        return Subscription::create([
            'customer' => $customerId,
            'items' => [
                ['price' => $priceId],
            ],
            'expand' => ['latest_invoice.payment_intent'],
        ]);
    }
}
