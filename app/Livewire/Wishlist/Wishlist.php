<?php

namespace App\Livewire\Wishlist;

use App\Models\Wishlist as WishlistModel;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Wishlist extends Component
{
    public $wishlist = [];

    public function __construct()
    {
        $this->wishlist = WishlistModel::get();
    }

    public function removeFromWishlist($id)
    {
        try {
            DB::beginTransaction();

            $wishlist = WishlistModel::where('id', $id);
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
        return view('livewire.wishlist.wishlist');
    }
}
