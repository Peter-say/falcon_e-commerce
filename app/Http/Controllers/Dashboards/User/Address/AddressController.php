<?php

namespace App\Http\Controllers\Dashboards\User\Address;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Services\Address\AddressService;
use App\Helpers\ApiHelper;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AddressController extends Controller
{
    protected $address_service;

    public function __construct(AddressService $address_service)
    {
        $this->address_service = $address_service;
    }

    public function validateData(array $data)
    {
        $validator = Validator::make($data, [
            'address'     => ['required', 'string', 'max:500'],
            'country'     => ['required', 'string'],
            'state'       => ['required', 'string'],
            'zip_code'    => ['required', 'string'],
            'phone_no'    => ['required', 'string'],
            'order_notes' => ['nullable', 'string'],
            'is_default'  => ['nullable', 'in:0,1,true,false,"0","1"'],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validated = $validator->validated();

        // Ensure is_default is a proper boolean for the database
        $validated['is_default'] = filter_var($data['is_default'] ?? false, FILTER_VALIDATE_BOOLEAN);

        return $validated;
    }

    public function store(Request $request)
    {
        try {
            $validated = $this->validateData($request->all());

            $address = $this->address_service->storeAddress($validated, auth()->id());

            return back()->with('success_message', 'Address saved successfully');
        } catch (ValidationException $e) {
            return back()->with('error_message', $e->getMessage());
        } catch (Exception $e) {
            return back()->with('error_message', "Unable to save address. Please try again.");
        }
    }

    public function update(Request $request, Address $address)
    {
        try {
            // Check if user owns the address
            if ($address->user_id !== auth()->id()) {
                throw new Exception("Unauthorized access to this address.");
            }

            $validated =   $validated = $this->validateData($request->all());
            //  dd($validated);
            $address = $this->address_service->updateAddress($address, $validated);
            
            return back()->with('success_message', 'Address updated successfully');
        } catch (ValidationException $e) {
            return back()->with('error_message', $e->getMessage());
        } catch (Exception $e) {
            return back()->with('error_message', "Unable to update address. Please try again.");
        }
    }
}
