<?php

namespace App\Http\Controllers\Dashboards\User\Payment;

use App\Http\Controllers\Controller;
use App\Services\Finance\Payment\PaymentService;
use App\Services\OrderService;
use App\Models\Order;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class PaymentController extends Controller
{
    protected $orderService;
    protected $paymentService;

    public function __construct(OrderService $orderService, PaymentService $paymentService)
    {
        $this->orderService = $orderService;
        $this->paymentService = $paymentService;
    }
    public function initialize(Request $request, OrderService $orderService, PaymentService $paymentService)
    {
        try {
            $user = auth()->user();
            $gateway = strtolower($request->gateway);

            // Step 1: Create Order Data
            [$order, $lineItems] = $orderService->createOrderFromCart($user, $request->amount, $gateway);

            // Step 2: Process Payment
            $result = $paymentService->pay($gateway, $order, $lineItems);

            DB::commit();
            if ($result['type'] === 'redirect') {
                return redirect()->to($result['url']);
            }

            // If Wallet (Instant success)
            $orderService->finalizeOrder($order);
            return redirect()->back()->with('success_message', 'Paid via Wallet!');
            $this->closePopup();
        } catch (\Exception $e) {
            DB::rollBack();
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

                $orderId = $session->metadata->order_id;
                $order = Order::findOrFail($orderId);

                if ($order->status !== 'Completed') {
                    $this->orderService->finalizeOrder($order);
                }

                return redirect()->route('user.dashboard.home')->with('success_message', 'Payment verified successfully!');
            }

            return redirect()->route('user.dashboard.checkout')->with('error_message', 'Payment could not be verified.');
        } catch (Exception $e) {
            return redirect()->route('user.dashboard.checkout')->with('error_message', 'Error confirming payment: ' . $e->getMessage());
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
