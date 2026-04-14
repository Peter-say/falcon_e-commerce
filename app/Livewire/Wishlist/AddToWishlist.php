<?php

namespace App\Livewire\Wishlist;

use App\Models\Wishlist;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AddToWishlist extends Component
{
    public $productId;

    protected $listeners = [
        'cartUpdated' => 'updateCartItemCount',
    ];
    public function mount($productId)
    {
        $this->productId = $productId;
    }

    protected $rules = [
        'product_id' => 'required|numeric|min:1',
    ];

    protected $messages = [
        'product_id.required' => 'The product ID is missing.',
    ];

    public function addToWishlist($id)
    {
        if (!Auth::check()) {
            session()->flash('error_message', 'You must be logged in to add to wishlist.');
            $this->dispatch('delayedClosePopup');
            return;
        }

        $user = Auth::user();
        $wishlist = Wishlist::where('product_id', $id)
            ->where('user_id', $user->id)
            ->first();

        if ($wishlist) {
            session()->flash('error_message', 'Product is already in your wishlist.');
            $this->dispatch('delayedClosePopup');
            return;
        }

        Wishlist::create([
            'user_id' => $user->id,
            'product_id' => $id,
        ]);

        $this->dispatch('cartUpdated');
        session()->flash('success_message', 'Item added to wishlist!');

        $this->dispatch('delayedClosePopup');
    }

    public function removeFromCart($item)
    {
        try {
            DB::beginTransaction();

            $wishlist = Wishlist::where('id', $item);
            $wishlist->delete();
            DB::commit();
            $this->dispatch('cartUpdated');
            return back()->with('success_message', 'Item removed from wishlist successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error_message', 'An error occurred while removing the item from the wishlist.');
        }
    }
    public function render()
    {
        return view('livewire.wishlist.add-to-wishlist');
    }
}
