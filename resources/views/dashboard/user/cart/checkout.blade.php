@extends('web.layouts.app')

@section('contents')
    <div class="row g-3">
        <div class="col-xl-4 order-xl-1">
            <div class="card">
                <div class="card-header bg-light btn-reveal-trigger d-flex flex-between-center">
                    <h5 class="mb-0">Order Summary</h5><a class="btn btn-link btn-sm btn-reveal text-600"
                        href="{{ route('shop.cart') }}"><span class="fas fa-pencil-alt"></span></a>
                </div>
                <div class="card-body">
                    <table class="table table-borderless fs--1 mb-0">
                        @foreach ($cartItems as $item)
                            <tr class="border-bottom">
                                <th class="ps-0 pt-0">{{ $item->product->name }} x {{ $item->quantity }}<div
                                        class="text-400 fw-normal fs--2">
                                        @foreach ($item->product->specifications as $spec)
                                            {{ $spec->property }}
                                        @endforeach
                                    </div>
                                </th>
                                <th class="pe-0 text-end pt-0">{{ $item->price }}</th>
                            </tr>
                        @endforeach
                        <tr class="border-bottom">
                            <th class="ps-0">Subtotal</th>
                            <th class="pe-0 text-end">
                                {{ formatCurrency($cartItems->sum('price')) }}
                            </th>
                        </tr>
                        {{-- <tr class="border-bottom">
                            <th class="ps-0">Coupon: <span class="text-success">40SITEWIDE</span></th>
                            <th class="pe-0 text-end">-$55</th>
                        </tr> --}}
                        <tr class="border-bottom">
                            <th class="ps-0">Shipping</th>
                            <th class="pe-0 text-end">{{ currencySymbol() }}20</th>
                        </tr>
                        <tr>
                            <th class="ps-0 pb-0">Total</th>
                            <th class="pe-0 text-end pb-0">{{ formatCurrency($cartItems->sum('price')) }}</th>
                        </tr>
                    </table>
                </div>
                <div class="card-footer d-flex justify-content-between bg-light">
                    <div class="fw-semi-bold">Payable Total</div>
                    <div class="fw-bold">{{ formatCurrency($cartItems->sum('price')) }}</div>
                </div>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="card mb-3">
                <div class="card-header bg-light">
                    <div class="row flex-between-center">
                        <div class="col-sm-auto">
                            <h5 class="mb-2 mb-sm-0">Your Shipping Address</h5>
                        </div>
                        <div class="col-sm-auto">
                            <button class="btn btn-falcon-default btn-sm" type="button" data-bs-toggle="modal"
                                data-bs-target="#addAddressModal">
                                <span class="fas fa-plus me-2" data-fa-transform="shrink-2"></span>Add New Address
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row" id="address-list-container">
                        @forelse ($shipping_address as $addr)
                            <div class="col-md-6 mb-3">
                                <div class="form-check mb-0 custom-radio radio-select">
                                    <input class="form-check-input" id="address-{{ $addr->id }}" type="radio"
                                        name="address_id" value="{{ $addr->id }}" @checked($addr->is_default)>
                                    <label class="form-check-label mb-0 fw-bold d-block" for="address-{{ $addr->id }}">
                                        {{ auth()->user()->name }}
                                        <span class="radio-select-content">
                                            <span>
                                                {{ $addr->address }}<br />
                                                {{ $addr->state }}, {{ $addr->country }} {{ $addr->zip_code }}
                                                <span class="d-block mb-0 pt-2">{{ $addr->phone_no }}</span>
                                            </span>
                                        </span>
                                    </label>
                                    <a class="fs--1 edit-address-btn" href="javascript:void(0)"
                                        data-id="{{ $addr->id }}" data-address="{{ $addr->address }}"
                                        data-state="{{ $addr->state }}" data-zip="{{ $addr->zip_code }}"
                                        data-phone="{{ $addr->phone_no }}" data-country="{{ $addr->country }}"
                                        data-default="{{ $addr->is_default }}">Edit</a>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-3">
                                <p class="text-500">No addresses found. Please add one to continue.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Payment Method</h5>
                </div>
                <div class="card-body">
                    <form id="payment-form" action="{{ route('user.dashboard.payment.initialize') }}" method="POST">
                        @csrf

                        <input type="hidden" name="amount" value="{{ $cartItems->sum('price') }}">

                        <div class="row gx-2 d-flex align-items-stretch">
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="gateway" id="pay-stripe" value="stripe"
                                    checked autocomplete="off">
                                <label
                                    class="btn btn-outline-primary w-100 h-100 py-3 d-flex align-items-center justify-content-center"
                                    for="pay-stripe">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="fab fa-stripe fa-2x mb-2"></i>
                                        <span class="fw-bold">Stripe</span>
                                        <small class="d-block mt-1 opacity-0">&nbsp;</small>
                                    </div>
                                </label>
                            </div>

                            <div class="col-4">
                                <input type="radio" class="btn-check" name="gateway" id="pay-paystack" value="paystack"
                                    autocomplete="off">
                                <label
                                    class="btn btn-outline-primary w-100 h-100 py-3 d-flex align-items-center justify-content-center"
                                    for="pay-paystack">
                                    <div class="d-flex flex-column align-items-center">
                                        <img src="../../assets/img/logos/paystack-logo.png" alt="Paystack" height="32"
                                            class="mb-2">
                                        <span class="fw-bold">Paystack</span>
                                        <small class="d-block mt-1 opacity-0">&nbsp;</small>
                                    </div>
                                </label>
                            </div>

                            <div class="col-4">
                                <input type="radio" class="btn-check" name="gateway" id="pay-wallet" value="wallet"
                                    autocomplete="off"
                                    {{ auth()->user()->wallet_balance < $cartItems->sum('price') ? 'disabled' : '' }}>
                                <label
                                    class="btn btn-outline-primary w-100 h-100 py-3 d-flex align-items-center justify-content-center"
                                    for="pay-wallet">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="fas fa-wallet fa-2x mb-2"></i>
                                        <span class="fw-bold">Wallet</span>
                                        <small class="d-block mt-1 text-dark fw-medium">
                                            {{ formatCurrency(auth()->user()->wallet_balance) }}
                                        </small>
                                    </div>
                                </label>
                            </div>
                        </div>

                        @if (auth()->user()->wallet_balance < $cartItems->sum('price'))
                            <div class="mt-2 text-center">
                                <small class="text-danger"><i class="fas fa-exclamation-circle me-1"></i> Insufficient
                                    wallet balance</small>
                            </div>
                        @endif

                        <div class="border-bottom border-dashed my-4"></div>

                        <div class="row align-items-center">
                            <div class="col-md-7 position-relative">
                                <div class="d-flex align-items-start">
                                    <img class="me-3" src="../../assets/img/icons/shield.png" alt="Shield"
                                        width="50">
                                    <div class="flex-1">
                                        <h6 class="mb-1">Secure Checkout</h6>
                                        <p class="fs--1 text-muted mb-0">
                                            Your transaction is encrypted and processed securely.
                                        </p>
                                        <a class="fs--1" href="#!">Learn more about protection</a>
                                    </div>
                                </div>
                                <div class="vertical-line d-none d-md-block"></div>
                            </div>

                            <div class="col-md-5 text-center text-md-end mt-4 mt-md-0">
                                <div class="fs-2 fw-semi-bold">Total: <span
                                        class="text-primary">{{ formatCurrency($cartItems->sum('price')) }}</span></div>
                                <button class="btn btn-success btn-lg mt-3 px-5 w-100 w-md-auto" type="submit"
                                    id="submit-button">
                                    Proceed to Pay
                                </button>
                                <p class="fs--1 mt-2 mb-0">By paying, you agree to the <a href="#!">Terms</a></p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="addAddressModal" tabindex="-1" role="dialog"
            aria-labelledby="addAddressModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form id="address-form" method="POST"
                        action="{{ route('user.dashboard.addresses.address.store') }}">
                        @csrf
                        <div id="method_field"></div> <input type="hidden" name="address_id" id="modal_id">

                        <div class="modal-header bg-light">
                            <h5 class="modal-title" id="addAddressModalLabel">New Shipping Address</h5>
                            <button class="btn-close" type="button" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label" for="modal_address">Street Address</label>
                                <input class="form-control" id="modal_address" name="address" type="text" required />
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label" for="modal_state">State</label>
                                    <input class="form-control" id="modal_state" name="state" type="text"
                                        required />
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label" for="modal_zip">Zip Code</label>
                                    <input class="form-control" id="modal_zip" name="zip_code" type="text"
                                        required />
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="modal_phone">Phone Number</label>
                                <input class="form-control" id="modal_phone" name="phone_no" type="text" required />
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="modal_country">Country</label>
                                <select class="form-select" id="modal_country" name="country" required>
                                    <option value="" selected disabled>Select a country</option>
                                    @foreach ($countries as $code => $name)
                                        <option value="{{ $name }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" id="modal_default" name="is_default" type="checkbox"
                                    value="1" />
                                <label class="form-check-label" for="modal_default">Set as default address</label>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-secondary btn-sm" type="button"
                                data-bs-dismiss="modal">Close</button>
                            <button class="btn btn-primary btn-sm" type="submit" id="save-address-btn">Save
                                Address</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.querySelectorAll('.edit-address-btn').forEach(button => {
            button.addEventListener('click', function() {
                const form = document.getElementById('address-form');
                const title = document.getElementById('addAddressModalLabel');
                const methodField = document.getElementById('method_field');

                title.innerText = 'Edit Shipping Address';
                // Change action to the update route
                form.action = `/user/dashboard/addresses/address/${this.dataset.id}`;
                methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';

                // Helper function to safely set values
                const setVal = (id, val) => {
                    const el = document.getElementById(id);
                    if (el) el.value = val || '';
                };

                setVal('modal_id', this.dataset.id);
                setVal('modal_address', this.dataset.address);
                setVal('modal_state', this.dataset.state);
                setVal('modal_zip', this.dataset.zip);
                setVal('modal_phone', this.dataset.phone);
                setVal('modal_country', this.dataset.country);

                const defaultCheck = document.getElementById('modal_default');
                if (defaultCheck) {
                    defaultCheck.checked = this.dataset.default == 1;
                }

                // Show the modal
                const modalEl = document.getElementById('addAddressModal');
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            });
        });

        // Reset logic for "Add New"
        const addNewBtn = document.querySelector('[data-bs-target="#addAddressModal"]');
        if (addNewBtn) {
            addNewBtn.addEventListener('click', function() {
                const form = document.getElementById('address-form');
                form.reset();
                form.action = "{{ route('user.dashboard.addresses.address.store') }}";
                document.getElementById('method_field').innerHTML = '';
                document.getElementById('addAddressModalLabel').innerText = 'New Shipping Address';
                document.getElementById('modal_id').value = '';
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const paymentForm = document.getElementById('payment-form');
            const submitButton = document.getElementById('submit-button');

            paymentForm.addEventListener('submit', function(e) {
                // Disable button to prevent multiple clicks
                submitButton.disabled = true;
                submitButton.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

                // Form will naturally submit the 'gateway' and 'amount' to your controller
            });
        });
    </script>
@endsection
