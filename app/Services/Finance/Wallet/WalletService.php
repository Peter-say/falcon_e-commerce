<?php

namespace App\Services\Finance\Wallet;

use App\Services\Finance\Payment\PaymentService;
use App\Services\Finance\Transaction\TransactionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletService
{
    protected $transactionService;

    public function __construct()
    {
        $this->transactionService = new TransactionService();
    }

    /**
     * Charge the wallet for an order purchase.
     */
    public function charge($user, $amount, $orderId)
    {
        return DB::transaction(function () use ($user, $amount, $orderId) {
            // Use lockForUpdate to prevent race conditions
            $wallet = $user->wallet()->lockForUpdate()->firstOrFail();

            if ($wallet->balance < $amount) {
                throw new \Exception('Insufficient wallet balance.');
            }

            $wallet->balance -= $amount;
            $wallet->save();

            // Record the transaction as a Purchase tied to an Order
            return $this->transactionService->recordTransaction([
                'user_id'  => $user->id,
                'order_id' => $orderId,
                'amount'   => $amount,
                'gateway'  => 'Wallet',
                'type'     => 'Purchase',
                'status'   => 'Completed' // Wallet charges are usually instant/completed
            ]);
        });
    }

    public function completeFunding($user, $amount, $gateway)
    {
        return DB::transaction(function () use ($user, $amount, $gateway) {
            $wallet = $user->wallet()->lockForUpdate()->firstOrFail();

            $wallet->balance += $amount;
            $wallet->save();

            return $this->transactionService->recordTransaction([
                'user_id'    => $user->id,
                'order_id'   => null,
                'amount'     => $amount,
                'gateway'    => $gateway,
                'type'       => 'Deposit',
                'status'     => 'Completed'
            ]);
        });
    }

    /**
     * Keep your original fund method for direct form submissions if needed,
     * but point it to the helper.
     */
    public function fund(Request $request, $user)
    {
        return $this->completeFunding($user, $request->amount, $request->gateway);
    }

    public function initiateFunding($amount, $gateway)
    {
        $user = auth()->user();

        // Move the "Virtual Item" logic here
        $lineItems = [[
            'price_data' => [
                'currency' => strtolower(currencyCountryCode()),
                'unit_amount' => (int) ($amount * 100),
                'product_data' => [
                    'name' => 'Wallet Top-up',
                    'description' => 'Credit for ' . $user->email,
                ],
            ],
            'quantity' => 1,
        ]];

        // Call the payment service from here
        // Note: We pass NULL for the order because this is funding
        return app(PaymentService::class)->pay($gateway, null, $lineItems, [
            'type' => 'wallet_funding',
            'user_id' => $user->id,
            'amount' => $amount
        ]);
    }
}
