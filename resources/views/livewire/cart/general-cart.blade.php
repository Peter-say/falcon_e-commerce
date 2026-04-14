<div style="display: inline-block;"> 
  
    @if (session()->has('success_message') || session()->has('error_message'))
        @include('notifications.pop-up')
    @endif

    <a wire:click.prevent="addToCart({{ $id }})" 
       class="btn btn-sm btn-falcon-default" 
       href="#" 
       data-bs-toggle="tooltip" 
       title="Add to Cart">
        <span class="fas fa-cart-plus"></span>
    </a>
</div>