<div class="card-body p-0">
    <div class="row gx-card mx-0 bg-200 text-900 fs--1 fw-semi-bold">
        <div class="col-9 col-md-8 py-2">Name</div>
        <div class="col-3 col-md-4">
            <div class="row">
                <div class="col-12 col-md-4 text-end py-2">Price</div>
            </div>
        </div>
    </div>
    @include('notifications.pop-up')
    @if (count($wishlist) > 0)
        @foreach ($wishlist as $wishlist)
            <div class="row gx-card mx-0 align-items-center border-bottom border-200">
                <div class="col-8 py-3">
                    <div class="d-flex align-items-center"><a href="{{route('shop.product.details', $wishlist->product->slug)}}">

                            <img class="img-fluid rounded-1 me-3 d-none d-md-block"
                                src="{{ asset('product/images/' . json_decode($wishlist->product->images)[0]) }}" alt=""
                                width="60" /> </a>


                        <div class="flex-1">
                            <h5 class="fs-0"><a class="text-900"
                                    href="{{route('shop.product.details', $wishlist->product->slug)}}">{{ $wishlist->product->name }}</a></h5>
                            <div class="fs--2 fs-md--1"><a class="text-danger" href="#!" wire:click="removeFromWishlist({{$wishlist->id}})">Remove</a></div>
                        </div>
                    </div>
                </div>
                 <div class="col-4 py-3">
                    <div class="row align-items-center">
                        <div class="col-md-4 text-end ps-0 order-0 order-md-1 mb-2 mb-md-0 text-600">
                           {{currencySymbol()}}{{ $wishlist->product->amount}}</div>
                            <span><button class="btn btn-primary">Move to cart</Button></span>
                    </div>
                </div>
            </div>
        @endforeach


        <div class="row fw-bold gx-card mx-0">
            <div class="col px-0">
                <div class="row gx-card mx-0 d-flex justify-content-end">
                    <div class="col-md-12 py-2 d-none d-md-block d-flex justify-content-end">Wishlist count: <b>{{$wishlist->count()}}</b></div>
                </div>
            </div>
        </div>
    @else
        <div class="d-flex justify-content-center mt-5 mb-5">
            <h4> No Items In The Wishlist Yet</h4>
        </div>
    @endif
</div>
