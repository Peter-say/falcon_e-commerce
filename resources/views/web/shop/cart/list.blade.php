@extends('web.layouts.app')

@section('contents')
    <div class="card">
        <div class="card-header">
            <div class="row justify-content-between">
                <div class="col-md-auto">
                    @livewire('cart-count')
                </div>
                <div class="col-md-auto"><a class="btn btn-sm btn-outline-secondary border-300 me-2 shadow-none"
                        href="/"> <span class="fas fa-chevron-left me-1" data-fa-transform="shrink-4"></span>Continue
                        Shopping</a><a class="btn btn-sm btn-primary" onclick="redirectToCheckout()">Checkout</a></div>
            </div>
        </div>

        @livewire('cart.shopping-cart')

        <div class="card-footer bg-light d-flex justify-content-end">
            <form class="me-3">
                <div class="input-group input-group-sm"><input class="form-control" type="text"
                        placeholder="Promocode" /><button class="btn btn-outline-secondary border-300 btn-sm shadow-none"
                        type="submit">Apply</button></div>
            </form><a class="btn btn-sm btn-primary" onclick="redirectToCheckout()">Checkout</a>
        </div>
    </div>


    <script>
        function redirectToCheckout() {
            if ({{ Auth::check() ? 'true' : 'false' }}) {
                window.location = '{{ route('user.dashboard.checkout') }}';
            } else {
                // Pass the destination as a query parameter called 'redirect'
                const checkoutUrl = '{{ route('user.dashboard.checkout') }}';
                window.location = '{{ route('login') }}?redirect=' + encodeURIComponent(checkoutUrl);
            }
        }
    </script>
@endsection
