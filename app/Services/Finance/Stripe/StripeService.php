<?php

namespace App\Services\Finance\Stripe;

use Stripe\Stripe;
use Stripe\Checkout\Session;

class StripeService
{
    public function createCheckoutSession($order, $lineItems, $extraMetadata = [])
    {
        $secret = config('services.stripe.secret_key');
        \Stripe\Stripe::setApiKey($secret);

        $formattedItems = array_map(function ($item) {
            $item['price_data']['currency'] = strtolower(currencyCountryCode());
            return $item;
        }, $lineItems);

        // Build Metadata
        // Default to 'direct_purchase' if no type is passed
        $metadata = array_merge([
            'type' => 'direct_purchase',
            'order_id' => $order ? $order->id : null,
            'user_id' => auth()->id(),
        ], $extraMetadata);

        return Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $formattedItems,
            'mode' => 'payment',
            'metadata' => $metadata,
            'success_url' => route('user.dashboard.payment.callback.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('user.dashboard.payment.callback.cancel'),
        ]);
    }
}
