<?php

namespace App\Livewire\Cart;

use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ShoppingCart extends Component
{

    public $cartItems = [];
    public $totalPrice;
    public $item;

    public function __construct($item = null)
    {
        $this->item = $item;
    }

    protected $listeners = [
        'cartUpdated' => 'updateCartItemCount',
    ];

    public function mount()
    {
        $this->updateCartItems();
        $this->calculateTotalPrice();
    }

    public function incrementQuantity($item)
    {
        $cartItem = $this->cartItems[$item];
        $cartItem->quantity++;
        $cartItem->save();
        $this->calculateTotalPrice();
    }

    public function decrementQuantity($item)
    {
        $cartItem = $this->cartItems[$item];
        if ($cartItem->quantity > 1) {
            $cartItem->quantity--;
            $cartItem->save();
            $this->calculateTotalPrice();
        }
    }

    public function removeFromCart($item)
    {
        try {
            DB::beginTransaction();

            $cartItem = $this->cartItems[$item];
            $cartItem->delete();
            $this->updateCartItems();
            $this->calculateTotalPrice();

            DB::commit();
            $this->dispatch('cartUpdated');
            return back()->with('success_message', 'Item removed from cart successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error_message', 'An error occurred while removing the item from the cart.');
        }
    }

    public function emitEvent()
    {
        $this->dispatchBrowserEvent('delayedClosePopup');
    }

    public function calculateTotalPrice()
    {
        $this->totalPrice = collect($this->cartItems)->sum(function ($cartItem) {
            return $cartItem->price * $cartItem->quantity;
        });
    }

    public function updateCartItems()
    {
        if (Auth::check()) {
            $user = Auth::user();
            // Get or Create the user's permanent cart
            $userCart = Cart::firstOrCreate(['user_id' => $user->id], ['status' => 'user']);

            // Move items from Guest ID to User ID
            $this->associateGuestCartItems($userCart);

            $this->cartItems = $userCart->cartItems()->with('product')->get();
        } else {
            $sessionId = session()->getId();
            // Guest view: check session_id OR the stashed guest_cart_id
            $guestCartId = session()->get('guest_cart_id');
            $cart = Cart::where('id', $guestCartId)
                ->orWhere('session_id', $sessionId)
                ->first();

            $this->cartItems = $cart ? $cart->cartItems()->with('product')->get() : collect();
        }

        $this->calculateTotalPrice();
    }

    public function associateGuestCartItems($userCart)
    {
        $sessionItems = session()->get('cartItems');

        if ($sessionItems && is_array($sessionItems)) {
            foreach ($sessionItems as $itemData) {
                // Find or update the item in the User's database cart
                $existing = CartItem::where('cart_id', $userCart->id)
                    ->where('product_id', $itemData['product_id'])
                    ->where('size', $itemData['size'] ?? null)
                    ->first();

                if ($existing) {
                    // If the user already had this item, just add the quantities
                    $existing->increment('quantity', $itemData['quantity']);
                } else {
                    // Otherwise, create a new row for the user
                    CartItem::create([
                        'cart_id'    => $userCart->id,
                        'product_id' => $itemData['product_id'],
                        'quantity'   => $itemData['quantity'],
                        'price'      => $itemData['price'],
                        'size'       => $itemData['size'] ?? null,
                    ]);
                }
            }

            // Cleanup: Clear the session array so it doesn't merge again on next refresh
            session()->forget('cartItems');
            session()->forget('guest_cart_id');

            // Optional: Delete any old Guest Cart rows in the DB to keep it clean
            Cart::where('session_id', session()->get('_previous.url')) // Attempt to find old session
                ->whereNull('user_id')
                ->delete();

            $this->dispatch('cartUpdated');
        }
    }
    public function render()
    {
        return view('livewire.cart.shopping-cart');
    }
}
