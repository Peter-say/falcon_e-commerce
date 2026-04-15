<?php

namespace App\Services\Finance\Stripe;

use Stripe\Stripe;
use Stripe\Checkout\Session;

class StripeService
{
    public function createCheckoutSession($order, $lineItems)
    {
        $secret = config('services.stripe.secret_key');

        if (!$secret) {
            throw new \Exception("Stripe Secret Key is missing. Check your .env and config/services.php");
        }

        \Stripe\Stripe::setApiKey($secret);
        $formattedItems = array_map(function ($item) {
            $item['price_data']['currency'] = strtolower(currencyCountryCode());
            return $item;
        }, $lineItems);

        return Session::create([
            'payment_method_types' => ['card'],
            'line_items' =>  $formattedItems,
            'mode' => 'payment',
            'metadata' => [
                'order_id' => $order->id,
                'type' => 'stripe'
            ],
            'success_url' => route('user.dashboard.payment.callback.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('user.dashboard.payment.callback.cancel'),
        ]);
    }
}
