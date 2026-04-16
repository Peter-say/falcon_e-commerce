<?php

namespace App\Services\Finance\Payment;

use App\Services\Finance\Stripe\StripeService;
use App\Services\Finance\Wallet\WalletService;

class PaymentService
{
    protected $stripe, $wallet;

    public function __construct(StripeService $stripe, WalletService $wallet)
    {
        $this->stripe = $stripe;
        $this->wallet = $wallet;
    }

    public function pay($gateway, $order, $lineItems, $metadata = [])
    {
        if ($gateway === 'stripe') {
            $session = $this->stripe->createCheckoutSession($order, $lineItems, $metadata);
            return ['type' => 'redirect', 'url' => $session->url];
        }

        if ($gateway === 'wallet') {
            // Wallet PAYMENTS always require an order
            if (!$order) {
                throw new \Exception("Cannot use wallet payment without an active order.");
            }

            $this->wallet->charge($order->user, $order->total, $order->id);
            return ['type' => 'success'];
        }

        throw new \Exception("Invalid payment gateway selected.");
    }
}
