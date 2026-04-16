<?php

namespace App\Http\Controllers\Dashboards\User\Payment;

use App\Http\Controllers\Controller;
use App\Services\Finance\Payment\PaymentService;
use App\Services\OrderService;
use App\Models\Order;
use App\Models\User;
use App\Services\Finance\Wallet\WalletService;
use App\Services\General\ActivityLogService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class PaymentController extends Controller
{
    protected $orderService;
    protected $paymentService;
    protected $walletService;

    public function __construct(OrderService $orderService, PaymentService $paymentService)
    {
        $this->orderService = $orderService;
        $this->paymentService = $paymentService;
        $this->walletService = new WalletService();
    }
    public function initialize(Request $request, OrderService $orderService, PaymentService $paymentService)
    {
        DB::beginTransaction();
        try {
            $user = auth()->user();
            $gateway = strtolower($request->gateway);

            [$order, $lineItems] = $orderService->createOrderFromCart($user, $request->amount, $gateway);

            $result = $paymentService->pay($gateway, $order, $lineItems);

            if ($result['type'] === 'redirect') {
                DB::commit();
                return redirect()->to($result['url']);
            }

            $orderService->finalizeOrder($order);
            DB::commit();
            return redirect()->back()->with('success_message', 'Paid via Wallet!');
            $this->closePopup();
        } catch (\Exception $e) {
            DB::rollBack();
            ActivityLogService::write('error', 'PAYMENT_FAILED', [
                'amount' => $request->amount,
                'reason' => $e->getMessage(),
                'order_id' => $order->id,
                'gateway_response' => $e->getTraceAsString() // Optional
            ]);
            return back()->with('error_message', 'Unable to make Payment');
            $this->closePopup();
        }
    }

    /**
     * Handle the return redirect from Stripe Checkout
     */
    public function success(Request $request)
    {
        $sessionId = $request->get('session_id');

        if (!$sessionId) {
            return redirect()->route('user.dashboard.checkout')->with('error_message', 'Payment session not found.');
        }

        try {
            Stripe::setApiKey(config('services.stripe.secret_key'));
            $session = Session::retrieve($sessionId);

            if ($session->payment_status === 'paid') {
                $metadata = $session->metadata;
                $type = $metadata->type ?? 'direct_purchase';

                // --- Case 1: Wallet Funding ---
                if ($type === 'wallet_funding') {
                    $user = User::findOrFail($metadata->user_id);

                    // We call the fund method with the data saved in metadata
                    $this->walletService->completeFunding(
                        $user,
                        $metadata->amount,
                        'Stripe'
                    );

                    return redirect()->back()->with('success_message', 'Wallet funded successfully!');
                }

                // --- Case 2: Direct Order Purchase ---
                $orderId = $metadata->order_id;
                $order = Order::findOrFail($orderId);

                if ($order->status !== 'Completed') {
                    $this->orderService->finalizeOrder($order);
                }

                return redirect()->back()->with('success_message', 'Order placed successfully!');
            }

            return redirect()->route('user.dashboard.checkout')->with('error_message', 'Payment could not be verified.');
        } catch (Exception $e) {
            ActivityLogService::write('error', 'PAYMENT_FAILED', [
                'reason' => $e->getMessage(),
            ]);
            return redirect()->route('user.dashboard.checkout')->with('error_message', 'Error confirming payment');
        }
    }

    /**
     * Handle the user clicking "Cancel" or "Back" on the Stripe page
     */
    public function cancel()
    {
        return redirect()->route('user.dashboard.checkout')->with('error_message', 'You cancelled the payment process.');
    }
    public function closePopup()
    {
        session()->forget('success_message');
        session()->forget('error_message');
    }
}
