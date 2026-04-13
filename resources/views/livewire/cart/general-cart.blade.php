 @include('notifications.pop-up')
<a wire:click="addToCart({{ $id }})" class="btn btn-sm btn-falcon-default" href="#!" data-bs-toggle="tooltip"
    data-bs-placement="top" title="Add to Cart">
    <span class="fas fa-cart-plus"></span></a>
