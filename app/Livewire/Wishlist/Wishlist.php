<?php

namespace App\Livewire\Wishlist;

use App\Models\Wishlist as WishlistModel;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Wishlist extends Component
{
    // We remove the constructor and use a method to fetch data
    // so the view stays updated after actions.

    public function removeFromWishlist($id)
    {
        $item = WishlistModel::where('id', $id)->where('user_id', Auth::id())->first();

        if ($item) {
            $item->delete();
            $this->dispatch('cartUpdated'); // Update header counters
            $this->dispatch('delayedClosePopup');
            session()->flash('success_message', 'Item removed from wishlist.');
        }
    }

    public function moveToCart($wishlistId)
    {
        $wishlistItem = WishlistModel::with('product')->find($wishlistId);

        if (!$wishlistItem) return;

        // 1. Find or Create User Cart
        $userCart = Cart::firstOrCreate(
            ['user_id' => Auth::id()],
            ['status' => 'User']
        );

        // 2. Check if product already exists in the cart
        $cartItem = CartItem::where('cart_id', $userCart->id)
            ->where('product_id', $wishlistItem->product_id)
            ->first();

        if ($cartItem) {
            // If it exists, notify the user and STOP. 
            // We do NOT delete from wishlist here so they don't lose the item record.
            session()->flash('error_message', 'This item is already in your cart. Please go to your cart to manage quantities.');
            $this->dispatch('delayedClosePopup');
            return;
        }

        // 3. If it doesn't exist, create it
        CartItem::create([
            'cart_id' => $userCart->id,
            'product_id' => $wishlistItem->product_id,
            'quantity' => 1,
            'price' => $wishlistItem->product->amount,
        ]);

        // 4. Remove from Wishlist only if successfully added to cart
        $wishlistItem->delete();

        // 5. Refresh UI
        $this->dispatch('cartUpdated');
        $this->dispatch('delayedClosePopup');
        session()->flash('success_message', 'Item moved to cart successfully!');
    }

    public function render()
    {
        // Fetching data inside render() ensures the list refreshes automatically
        $wishlist = WishlistModel::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view('livewire.wishlist.wishlist', [
            'wishlist' => $wishlist
        ]);
    }
}
