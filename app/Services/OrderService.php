<?php

namespace App\Services;

use App\Services\Finance\Transaction\TransactionService;
use App\Models\{Order, OrderItem, Cart, Address};
use Illuminate\Support\Facades\DB;

class OrderService
{
    protected $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function createOrderFromCart($user, $amount, $gateway)
    {
        return DB::transaction(function () use ($user, $amount, $gateway) {
            $cart = Cart::where('user_id', $user->id)->with('cartItems.product')->firstOrFail();
            $address = Address::where('user_id', $user->id)->where('is_default', '1')->firstOrFail();

            $order = Order::create([
                'user_id' => $user->id,
                'total' => $amount,
                'status' => 'Pending',
                'shipping_address_id' => $address->id,
                'tracking_number' => Order::generateTrackingNumber(),
            ]);

            $lineItems = $this->processOrderItems($order, $cart);

            // Use the shared service!
            $this->transactionService->recordTransaction([
                'user_id'  => $user->id,
                'order_id' => $order->id,
                'amount'   => $amount,
                'gateway'  => $gateway,
                'type'     => 'Purchase'
            ]);

            return [$order, $lineItems];
        });
    }

    private function processOrderItems($order, $cart)
    {
        $lineItems = [];
        foreach ($cart->cartItems as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->price,
            ]);

            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'unit_amount' => (int) ($item->price * 100),
                    'product_data' => ['name' => $item->product->name],
                ],
                'quantity' => $item->quantity,
            ];
        }
        return $lineItems;
    }

    public function finalizeOrder($order)
    {
        $order->update(['status' => 'Completed']);

        // Finalize the financial side via service
        if ($order->transaction) {
            $this->transactionService->completeTransaction($order->transaction);
        }

        // Cleanup cart
        $cart = Cart::where('user_id', $order->user_id)->first();
        if ($cart) {
            $cart->cartItems()->delete();

            $cart->delete();
        }
    }
}
