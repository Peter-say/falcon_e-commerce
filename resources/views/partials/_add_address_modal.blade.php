 <div class="modal fade" id="addAddressModal" tabindex="-1" role="dialog" aria-labelledby="addAddressModalLabel"
     aria-hidden="true">
     <div class="modal-dialog" role="document">
         <div class="modal-content">
             <form id="address-form" method="POST" action="{{ route('user.dashboard.addresses.address.store') }}">
                 @csrf
                 <div id="method_field"></div> <input type="hidden" name="address_id" id="modal_id">

                 <div class="modal-header bg-light">
                     <h5 class="modal-title" id="addAddressModalLabel">New Shipping Address</h5>
                     <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                 </div>

                 <div class="modal-body">
                     <div class="mb-3">
                         <label class="form-label" for="modal_address">Street Address</label>
                         <input class="form-control" id="modal_address" name="address" type="text" required />
                     </div>
                     <div class="row">
                         <div class="col-6 mb-3">
                             <label class="form-label" for="modal_state">State</label>
                             <input class="form-control" id="modal_state" name="state" type="text" required />
                         </div>
                         <div class="col-6 mb-3">
                             <label class="form-label" for="modal_zip">Zip Code</label>
                             <input class="form-control" id="modal_zip" name="zip_code" type="text" required />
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
                     <button class="btn btn-secondary btn-sm" type="button" data-bs-dismiss="modal">Close</button>
                     <button class="btn btn-primary btn-sm" type="submit" id="save-address-btn">Save
                         Address</button>
                 </div>
             </form>
         </div>
     </div>
 </div>
 <script>
     document.querySelectorAll('.edit-address-btn').forEach(button => {
         button.addEventListener('click', function() {
             const form = document.getElementById('address-form');
             const title = document.getElementById('addAddressModalLabel');
             const methodField = document.getElementById('method_field');

             // SAFETY: Stop if the form doesn't exist on this specific page
             if (!form) return;

             if (title) title.innerText = 'Edit Shipping Address';

             form.action = `/user/dashboard/addresses/address/${this.dataset.id}`;
             if (methodField) {
                 methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
             }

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

             const modalEl = document.getElementById('addAddressModal');
             if (modalEl) {
                 // Use standard Bootstrap 5 initialization
                 const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                 modal.show();
             }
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
 </script>
