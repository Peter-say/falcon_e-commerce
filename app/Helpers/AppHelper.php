<?php

use App\Constants\CurrencyConstants;
use App\Models\Currency;
use App\Models\HotelSoftware\ExpenseCategory;
use App\Models\HotelSoftware\ExpenseItem;
use App\Models\HotelSoftware\Guest;
use App\Models\HotelSoftware\HotelCurrency;
use App\Models\HotelSoftware\ItemCategory;
use App\Models\HotelSoftware\ItemSubCategory;
use App\Models\HotelSoftware\Outlet;
use App\Models\HotelSoftware\Room;
use App\Models\HotelSoftware\StoreItem;
use App\Models\HotelSoftware\Supplier;
use App\Models\HotelSoftware\WalkInCustomer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Torann\GeoIP\Facades\GeoIP;

function getModelItems($model)
{
    $model_list = null;

    $hotel_id = User::getAuthenticatedUser()->hotel?->id;

    if ($model == 'countries') {
        $model_list = DB::table('countries')->select('id', 'name')->orderBy('name', 'asc')->get();
    } elseif ($model == 'states') {
        $model_list = DB::table('states')->select('id', 'name')->orderBy('name', 'asc')->get();
    } elseif ($model == 'currencies') {
        $model_list = DB::table('currencies')->orderBy('name', 'asc')->get();
    }
    return $model_list;
}

function getStatusAsString(int $status): string
{
    if ($status === 1) {
        return 'Active';
    } else {
        return 'Inactive';
    }
}
function getItemAvailability(int $status): string
{
    if ($status === 1) {
        return 'Available';
    } else {
        return 'Not Available';
    }
}
function getStatuses($status = null)
{
    $statuses = [
        'pending' => [
            'icon' => 'fas fa-hourglass-start',
            'color' => 'text-warning',
            'label' => 'Pending'
        ],
        'in_progress' => [
            'icon' => 'fas fa-spinner',
            'color' => 'text-info',
            'label' => 'In Progress'
        ],
        'ready' => [
            'icon' => 'fas fa-check',
            'color' => 'text-success',
            'label' => 'Ready'
        ],
    ];
    if ($status) {
        return $statuses[$status] ?? null;
    }

    return $statuses;
}


function formatLarge($number)
{
    if ($number >= 1000000) {
        return number_format($number / 1000000, 1) . 'M';
    } elseif ($number >= 1000) {
        return number_format($number / 1000, 1) . 'K';
    } else {
        return number_format($number);
    }
}

function formatNumber($number)
{
    return number_format($number, 2);
}

function formatCurrency($amount, $currencyCode = null)
{
    $currency = $currencyCode ? Currency::where('short_name', $currencyCode)->first() : getCurrency();
    $shippingCost = 20; // Example shipping cost, replace with actual logic if needed
    if ($currency) {
        return $currency->symbol . ' ' . formatNumber($amount + $shippingCost);
    }
    return formatNumber($amount);
}

if (!function_exists('getStorageUrl')) {
    function getStorageUrl($relativePath)
    {
        if (app()->environment('local')) {
            return url($relativePath);
        } else {
            return url("public/{$relativePath}");
        }
    }
}

if (!function_exists('getStoragePath')) {
    function getStoragePath($relativePath)
    {
        if (app()->environment('local')) {
            return public_path($relativePath);
        } else {
            return public_path($relativePath);
        }
    }
}



function getCountry()
{
    $ip = request()->ip();
    if ($ip === '127.0.0.1' || $ip === '::1') {
        return 'Nigeria';
    }
    $url = "http://ip-api.com/json/{$ip}";
    $response = file_get_contents($url);
    $location = json_decode($response, true);

    return $location['status'] === 'success' ? $location['country'] : 'Unknown';
}
function getCurrencyCode()
{
    $location_currency = getCountry();
    $currency_code = array_search($location_currency, CurrencyConstants::CURRENCY_MAPPING) ?: 'USD';
    return $currency_code;
}

function getCurrency()
{
    $location_currency = getCountry();
    $currency_code = array_search($location_currency, CurrencyConstants::CURRENCY_MAPPING) ?: 'USD';
    $currency = Currency::where('short_name', $currency_code)->first();
    return $currency;
}

function currencySymbol()
{
    return getCurrency()?->symbol;
}

function currencyCountryCode()
{
    return getCurrency()?->short_name;
}
