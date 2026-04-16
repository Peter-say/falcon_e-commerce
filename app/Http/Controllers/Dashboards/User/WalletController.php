<?php

namespace App\Http\Controllers\Dashboards\User;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Finance\Payment\PaymentService;
use App\Services\Finance\Wallet\WalletService;
use App\Services\General\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    protected $wallet_service;

    public function __construct()
    {
        $this->wallet_service = new WalletService();
    }
    public function showBalance()
    {
        $user = Auth::user();
        $wallet = $user->wallet;
    }
    public function fund(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'gateway' => 'required|string'
        ]);

        try {
            // Just call the service
            $result = $this->wallet_service->initiateFunding(
                $request->amount,
                strtolower($request->gateway)
            );

            if (isset($result['type']) && $result['type'] === 'redirect') {
                return redirect()->to($result['url']);
            }

            return back()->with('error_message', 'Payment initialization failed.');
        } catch (\Throwable $th) {
            ActivityLogService::write('error', 'WALLET_FUNDING_INIT_FAILED', [
                'amount' => $request->amount,
                'reason' => $th->getMessage(),
            ]);

            return back()->with('error_message', 'Unable to initiate funding: ' . $th->getMessage());
        }
    }


    public function deductFunds(Request $request)
    {
        try {
            $user = User::getAuthenticatedUser();
            $amount = $request->input('amount');
            $order_id = $request->input('order_id');
            $this->wallet_service->charge($user, $amount, $order_id);
            return back()->with('success_message', 'Wallet deducted successfully');
        } catch (\Throwable $th) {
            ActivityLogService::write('error', 'WALLET_PAYMENT_FAILED', [
                'amount' => $request->amount,
                'reason' => $th->getMessage(),
                'gateway_response' => $th->getTraceAsString()
            ]);
            return back()->with('error_message', 'Unable to process this transaction');
        }
    }
}
