<div class="card-body p-0">
    {{-- Pop-up must be inside the root div --}}
    @include('notifications.pop-up')

    <div class="row gx-card mx-0 bg-200 text-900 fs--1 fw-semi-bold d-none d-md-flex">
        <div class="col-md-8 py-2">Product</div>
        <div class="col-md-4 py-2 text-end">Price & Actions</div>
    </div>

    @if ($wishlist->count() > 0)
        @foreach ($wishlist as $item)
            {{-- Use wire:key so Livewire doesn't get confused when items are removed --}}
            <div class="row gx-card mx-0 align-items-center border-bottom border-200"
                wire:key="wish-item-{{ $item->id }}">
                <div class="col-8 col-md-8 py-3">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('shop.product.details', $item->product->slug) }}">
                            <img class="img-fluid rounded-1 me-3 d-none d-md-block"
                                src="{{ asset('product/images/' . json_decode($item->product->images)[0]) }}"
                                width="60" alt="{{ $item->product->name }}" />
                        </a>
                        <div class="flex-1">
                            <h5 class="fs-0 mb-1">
                                <a class="text-900" href="{{ route('shop.product.details', $item->product->slug) }}">
                                    {{ $item->product->name }}
                                </a>
                            </h5>
                            <div class="fs--2 fs-md--1">
                                <a class="text-danger fw-semi-bold" href="#!"
                                    wire:click.prevent="removeFromWishlist({{ $item->id }})">
                                    <span class="fas fa-trash-alt me-1"></span>Remove
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-4 col-md-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-md-12 text-end">
                            <div class="fw-bold text-primary mb-2">
                                {{ currencySymbol() }}{{ number_format($item->product->amount, 2) }}
                            </div>
                            <button wire:click="moveToCart({{ $item->id }})"
                                class="btn btn-sm btn-primary w-100 w-md-auto shadow-none" wire:loading.attr="disabled">

                                {{-- Show a spinner when processing --}}
                                <span wire:loading wire:target="moveToCart({{ $item->id }})"
                                    class="spinner-border spinner-border-sm me-1"></span>

                                <span wire:loading.remove wire:target="moveToCart({{ $item->id }})"
                                    class="fas fa-cart-plus me-1"></span>

                                <span>Move to Cart</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="bg-light px-card py-3">
            <div class="row d-flex justify-content-end">
                <div class="col-auto">
                    <span class="text-700">Wishlist count:</span>
                    <span class="fw-bold">{{ $wishlist->count() }}</span>
                </div>
            </div>
        </div>
    @else
        <div class="text-center mt-5 mb-5 py-5">
            <div class="mb-3"><span class="far fa-heart fa-4x text-200"></span></div>
            <h4 class="text-400">Your wishlist is empty</h4>
            <a href="/" class="btn btn-primary btn-sm mt-3">Go Shopping</a>
        </div>
    @endif
</div>
