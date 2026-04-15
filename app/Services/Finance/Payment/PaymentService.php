<?php

namespace App\Services\Finance\Payment;

use App\Services\Finance\Stripe\StripeService;
use App\Services\Finance\Wallet\WalletService;

class PaymentService {
    protected $stripe, $wallet;

    public function __construct(StripeService $stripe, WalletService $wallet) {
        $this->stripe = $stripe;
        $this->wallet = $wallet;
    }

    public function pay($gateway, $order, $lineItems) {
        if ($gateway === 'stripe') {
            $session = $this->stripe->createCheckoutSession($order, $lineItems);
            return ['type' => 'redirect', 'url' => $session->url];
        }

        if ($gateway === 'wallet') {
            $this->wallet->charge($order->user, $order->total);
            return ['type' => 'success'];
        }

        throw new \Exception("Invalid payment gateway.");
    }
}