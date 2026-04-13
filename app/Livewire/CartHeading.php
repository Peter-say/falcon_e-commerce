<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class CartHeading extends Component
{
    public $cartCount = 0;

    protected $listeners = ['cartUpdated' => 'updateCount'];

    public function mount()
    {
        $this->updateCount();
    }

    public function updateCount()
    {
        $count = 0;
        if (Auth::check()) {
            $user = Auth::user();
            $cart = $user->cart()->first();
            if ($cart) {
                $count = $cart->cartItems()->count();
            }
        } else {
            $sessionId = session()->getId();
            $cart = Cart::where('session_id', $sessionId)->first();
            if ($cart) {
                $count = $cart->cartItems()->count();
            }
        }
        $this->cartCount = $count;
    }

    public function render()
    {
        return view('livewire.cart-heading');
    }
}