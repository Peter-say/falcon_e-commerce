<?php

namespace App\Services\Address;

use App\Models\Address;
use Illuminate\Support\Facades\DB;

class AddressService
{
    public function storeAddress(array $data, $userId)
    {
        return DB::transaction(function () use ($data, $userId) {
            $isDefault = $data['is_default'] ?? false;
            unset($data['is_default']);

            $address = Address::create(array_merge($data, [
                'user_id' => $userId,
                'is_default' => false 
            ]));

            if ($isDefault) {
                $address->setAsDefault();
            }

            return $address->fresh();
        });
    }

    public function updateAddress(Address $address, array $data)
    {
        return DB::transaction(function () use ($address, $data) {
            $isDefault = $data['is_default'] ?? false;
            unset($data['is_default']);

            $address->update($data);

            if ($isDefault) {
                $address->setAsDefault();
            } else {
                $address->is_default = false;
                $address->save();
            }

            return $address->fresh();
        });
    }
}