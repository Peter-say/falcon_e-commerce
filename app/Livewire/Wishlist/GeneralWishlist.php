<?php

namespace App\Livewire\Wishlist;

use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class GeneralWishlist extends Component
{
    public $productId;

    public function mount($id)
    {
        $this->productId = $id;
    }

    public function addToWishlist($productId)
    {
        // 1. STRICT AUTH CHECK
        if (!Auth::check()) {
            session()->flash('error_message', 'Please log in to add items to your wishlist.');
            $this->dispatch('delayedClosePopup');
            return; // Stop execution here
        }

        $user = Auth::user();

        // 2. CHECK FOR EXISTING ITEM
        $exists = Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->exists();

        if ($exists) {
            session()->flash('error_message', 'This item is already in your wishlist.');
        } else {
            // 3. SAVE TO DATABASE
            Wishlist::create([
                'user_id' => $user->id,
                'product_id' => $this->productId,
            ]);
            
            session()->flash('success_message', 'Item added to wishlist!');
            $this->dispatch('wishlistUpdated'); // Notify other components (like a counter)
        }

        // Trigger the popup animation
        $this->dispatch('delayedClosePopup');
    }

    public function render()
    {
        return view('livewire.wishlist.general-wishlist');
    }
}