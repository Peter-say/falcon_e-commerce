<div style="display: inline-block;">
    @include('notifications.pop-up')

    <button wire:click="addToWishlist({{ $productId }})" class="btn btn-sm btn-outline-danger border border-300"
        data-bs-toggle="tooltip" title="Add to Wish List">
        <span class="far fa-heart"></span>
    </button>
</div>
