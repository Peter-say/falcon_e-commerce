<?php

namespace App\Http\Controllers\Dashboards\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
  public function checkout()
  {
    session(['checkout_page' => route('user.dashboard.checkout')]);

    $user = auth()->user()->load(['addresses', 'wallet', 'cart.cartItems']);

    $cart = Cart::where('user_id', $user->id)->first();

    if (!$cart || $cart->cartItems->isEmpty()) {
      return redirect()->route('shop.cart')->with('error_message', 'Your cart is empty.');
    }

    $cartItems = $cart->cartItems;
    $totalPrice = $cart->calculateTotalPrice();

    $countries = DB::table('countries')->pluck('name', 'phonecode');

    return view('dashboard.user.cart.checkout', [
      'user'             => $user,
      'shipping_address' => $user->addresses,
      'cartItems'        => $cartItems,
      'totalPrice'       => $totalPrice,
      'wallet'           => $user->wallet,
      'countries'        => $countries,
    ]);
  }
}
