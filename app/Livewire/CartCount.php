<?php

namespace App\Livewire;

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CartCount extends Component
{
    public $cartCount;

    protected $listeners = ['cartUpdated' => 'updateCartCount'];

    public function updateCartCount()
    {
        $this->cartCount = $this->countCartItems();
    }

    public function mount()
    {
        $this->cartCount = $this->countCartItems();
    }

    public function countCartItems()
    {
        $count = 0;

        if (Auth::check()) {
            $user = Auth::user();
            $userCart = $user->cart()->first();
            if ($userCart) {
                $count = $userCart->cartItems()->count();
            }

            // Check if there's a guest cart waiting to be merged
            $guestCartId = session()->get('guest_cart_id');
            $guestCart = Cart::where('id', $guestCartId)->whereNull('user_id')->first();
            if ($guestCart) {
                $count += $guestCart->cartItems()->count();
            }
        } else {
            $sessionId = session()->getId();
            $guestCartId = session()->get('guest_cart_id');
            $cart = Cart::where('id', $guestCartId)
                ->orWhere('session_id', $sessionId)
                ->first();

            if ($cart) {
                $count = $cart->cartItems()->count();
            }
        }

        return $count;
    }

    public function render()
    {
        return view('livewire.cart-count');
    }
}
