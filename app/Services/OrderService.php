<?php

namespace App\Services;

use App\Models\{Order, OrderItem, Transaction, Cart, Product, Address, Payment};
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function createOrderFromCart($user, $amount, $gateway)
    {
        return DB::transaction(function () use ($user, $amount, $gateway) {
            $cart = Cart::where('user_id', $user->id)->firstOrFail();
            $address = Address::where('user_id', $user->id)->where('is_default', '1')->firstOrFail();

            // 1. Create Order
            $order = Order::create([
                'user_id' => $user->id,
                'total' => $amount,
                'status' => 'Pending',
                'shipping_address_id' => $address->id,
                'tracking_number' => Order::generateTrackingNumber(),
            ]);

            // 2. Create Items & Transaction
            $lineItems = [];
            foreach ($cart->cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                ]);

                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'usd',
                        'unit_amount' => intval($item->price * 100),
                        'product_data' => ['name' => $item->product->name],
                    ],
                    'quantity' => $item->quantity,
                ];
            }

            Transaction::create([
                'user_id' => $user->id,
                'order_id' => $order->id,
                'payment_method' => $gateway,
                'amount' => $amount,
                'type' => 'Purchase',
                'status' => 'Pending',
                'reference_no' => (new Transaction)->generateTransactionReference(),
            ]);

            Payment::create([
                'provider' => $gateway,
                'amount' => $amount,
                'status' => 'Pending',
            ]);

            return [$order, $lineItems];
        });
    }

    public function finalizeOrder($order)
    {
        $order->update(['status' => 'Completed']);
        $order->transaction->update(['status' => 'Completed']);
        

        $cart = Cart::where('user_id', $order->user_id)->first();
        if ($cart) {
            $cart->cartItems()->delete();
            $cart->delete();
        }
    }
}
