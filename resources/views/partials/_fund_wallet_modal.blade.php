<div class="modal fade" id="fundWalletModal" tabindex="-1" aria-labelledby="fundWalletModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="fundWalletModalLabel font-sans-serif">Fund Your Wallet</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('user.dashboard.wallet.fund') }}" method="POST" id="wallet-form">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Amount to Fund</label>
                        <div class="input-group">
                            <span class="input-group-text">{{ currencySymbol() }}</span>
                            <input type="number" name="amount" class="form-control" placeholder="0.00" min="1"
                                required>
                        </div>
                    </div>

                    <label class="form-label">Select Payment Provider</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="gateway" id="fund-stripe" value="stripe"
                                checked>
                            <label class="btn btn-outline-primary w-100 py-3" for="fund-stripe">
                                <i class="fab fa-stripe fa-lg d-block mb-1"></i> Stripe
                            </label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="gateway" id="fund-paystack" value="paystack">
                            <label class="btn btn-outline-primary w-100 py-3" for="fund-paystack">
                                <i class="fas fa-credit-card fa-lg d-block mb-1"></i> Paystack
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="submit-wallet-form" class="btn btn-success">Initialize Funding</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const paymentForm = document.getElementById('wallet-form');
        const submitButton = document.getElementById('submit-wallet-form');

        paymentForm.addEventListener('submit', function(e) {
            // Disable button to prevent multiple clicks
            submitButton.disabled = true;
            submitButton.innerHTML =
                '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

            // Form will naturally submit the 'gateway' and 'amount' to your controller
        });
    });
</script>
