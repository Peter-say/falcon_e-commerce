<?php

namespace App\Services\Finance\Wallet;

class WalletService
{
    public function charge($user, $amount)
    {
        $wallet = $user->wallet;
        if ($wallet->balance < $amount) {
            throw new \Exception('Insufficient wallet balance.');
        }

        $wallet->balance -= $amount;
        $wallet->save();
        return true;
    }
}
