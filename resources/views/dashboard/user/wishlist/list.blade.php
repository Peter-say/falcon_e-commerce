@extends('web.layouts.app')

@section('contents')
    <div class="card">
        <div class="card-header">
            <div class="row justify-content-between">
                <div class="col-md-auto">
                  {{-- @livewire('wishlist-count') --}}
                </div>
                <div class="col-md-auto"><a class="btn btn-sm btn-outline-secondary border-300 me-2 shadow-none"
                        href="/"> <span class="fas fa-chevron-left me-1" data-fa-transform="shrink-4"></span>Continue
                        Shopping</a></div>
            </div>
        </div>

        @livewire('wishlist.wishlist')

    </div>
@endsection
