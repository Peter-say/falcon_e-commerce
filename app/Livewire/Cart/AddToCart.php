<?php

namespace App\Livewire\Cart;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Facades\Session;

class AddToCart extends Component
{
    protected $listeners = [
        'cartUpdated' => 'updateCartItemCount',
    ];

    public $product;
    public $id;
    public $related_products;
    public $quantity;
    public $size;
    public $price;

    protected $rules = [
        'quantity' => 'required|numeric|min:1',
        'size' => 'nullable',
    ];

    protected $messages = [
        'quantity.required' => 'Please enter a quantity.',
        'quantity.numeric' => 'Quantity must be a number.',
        'quantity.min' => 'Quantity must be at least 1.',
        'size.nullable' => 'Please select a size.',
    ];

    public function incrementQuantity()
    {
        $this->quantity++;
    }

    public function decrementQuantity()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function emitEvent()
    {
        $this->dispatchBrowserEvent('delayedClosePopup');
    }

    public function addToCart($id)
    {
        $this->validate();

        if (Auth::check()) {
            $user = Auth::user();
            $userCart = Cart::firstOrCreate(
                ['user_id' => $user->id],
                ['status' => 'user']
            );
        } else {
            $userCart = $this->getGuestCart();

            // Update Session for Guest
            $cartItems = session()->get('cartItems', []);
            $found = false;
            foreach ($cartItems as &$item) {
                if ($item['product_id'] == $id && $item['size'] == $this->size) {
                    $item['quantity'] += $this->quantity;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $cartItems[] = [
                    'product_id' => $id,
                    'quantity' => $this->quantity,
                    'price' => $this->product->amount,
                    'size' => $this->size,
                ];
            }
            session()->put('cartItems', $cartItems);
        }

        // Update Database (CartItem)
        $cartItem = CartItem::where('cart_id', $userCart->id)
            ->where('product_id', $id)
            ->where('size', $this->size)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $this->quantity);
        } else {
            CartItem::create([
                'cart_id' => $userCart->id,
                'product_id' => $id,
                'quantity' => $this->quantity,
                'price' => $this->product->amount,
                'size' => $this->size,
            ]);
        }

        $this->resetInput();
        $this->dispatch('cartUpdated');
        session()->flash('success_message', 'Item added to cart successfully');
    }


    public function closePopup()
    {
        // This method will be called when the close button is clicked
    }

    private function getGuestCart()
    {
        $sessionId = session()->getId();

        // Search for any existing guest cart with this session
        $guestCart = Cart::where('session_id', $sessionId)
            ->whereNull('user_id')
            ->first();

        if (!$guestCart) {
            $guestCart = Cart::create([
                'session_id' => $sessionId,
                'status' => 'guest'
            ]);
        }

        // Explicitly write to session
        session()->put('guest_cart_id', $guestCart->id);
        session()->save(); // Force save to database/cookie immediately

        return $guestCart;
    }

    private function resetInput()
    {
        $this->quantity = null;
        $this->size = null;
    }

    public function mount($id)
    {
        $this->product = Product::with('cartItem')->where('status', 'active')->where('id', $id)->first();
        $this->countCartItems();
    }

    public function countCartItems()
    {
        $count = 0;

        if (Auth::check()) {
            // User is authenticated
            $user = Auth::user();
            $cart = $user->cart()->first();

            if ($cart) {
                $count = $cart->cartItems()->count();
            }

            $guestCartItems = Session::get('cartItems', []);
            $guestCartItems = session()->get('cartItems', []);
            $count += count($guestCartItems);
        } else {
            // User is not authenticated (guest)
            $sessionId = session()->getId();
            $cart = Cart::where('session_id', $sessionId)->first();

            if ($cart) {
                $count = $cart->cartItems()->count();
            }
        }

        return $count;
    }

    public function render()
    {
        return view('livewire.cart.add-to-cart');
    }
}
