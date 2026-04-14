<div style="display: inline-block;">
    @include('notifications.pop-up')

    <a wire:click.prevent="addToWishlist({{ $productId }})" 
       class="btn btn-sm btn-falcon-default me-2" 
       href="#!" 
       data-bs-toggle="tooltip" 
       title="Add to Wish List">
        <span class="far fa-heart"></span>
    </a>
</div>