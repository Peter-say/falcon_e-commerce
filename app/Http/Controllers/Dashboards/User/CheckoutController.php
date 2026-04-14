<?php

namespace App\Http\Controllers\Dashboards\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
  public function checkout()
  {
    // Set redirect session
    session(['checkout_page' => route('user.dashboard.checkout')]);

    $user = auth()->user()->load(['addresses', 'wallet', 'cart.cartItems']);

    $cart = Cart::where('user_id', $user->id)->first();

    if ($cart) {
      $cartItems = $cart->cartItems;
    }
    $cartItems = $cart->cartItems;
  
    $totalPrice = $cart ? $cart->calculateTotalPrice() : 0;

    // Fetch countries for the modal
    $countries = DB::table('countries')->pluck('name', 'phonecode');

    return view('dashboard.user.cart.checkout', [
      'user'             => $user,
      'shipping_address' => $user->addresses, // Uses the relationship
      'cartItems'        => $cartItems,
      'totalPrice'       => $totalPrice,
      'wallet'           => $user->wallet,
      'countries'        => $countries,
    ]);
  }
}
