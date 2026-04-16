<?php

namespace App\Services\Finance\Transaction;

use App\Models\Transaction;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class TransactionService
{
    /**
     * Create a universal transaction record.
     */
    public function recordTransaction(array $data)
    {
        return DB::transaction(function () use ($data) {
            $transaction = Transaction::create([
                'user_id'        => $data['user_id'],
                'order_id'       => $data['order_id'] ?? null, // Nullable for wallet
                'payment_method' => $data['gateway'],
                'amount'         => $data['amount'],
                'type'           => $data['type'], // 'Purchase', 'Deposit', etc.
                'status'         => $data['status'] ?? 'Pending',
                'reference_no'   => (new Transaction)->generateTransactionReference(),
            ]);

            Payment::create([
                'transaction_id' => $transaction->id,
                'order_id'       => $data['order_id'] ?? null,
                'provider'       => $data['gateway'],
                'amount'         => $data['amount'],
                'status'         => $data['status'] ?? 'Pending',
            ]);

            return $transaction;
        });
    }

    public function completeTransaction($transaction)
    {
        $transaction->update(['status' => 'Completed']);
        $transaction->payment()->update(['status' => 'Completed']);
    }
}
