<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Support\Facades\Session;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        // 1. Check if we manually passed a redirect URL in the request
        if ($request->has('redirect')) {
            return redirect()->to($request->get('redirect'));
        }

        // 2. Check if Laravel's 'intended' URL is set in session
        // 3. Fallback to the default dashboard
        return $request->wantsJson()
            ? response()->json(['two_factor' => false])
            : redirect()->intended(config('fortify.home'));
    }
}
