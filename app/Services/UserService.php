<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function getAuthUser()
    {
        return Auth::guard('web')->user();
    }

    public function changePassword($request)
    {
        $passwordString = $request->input('password');
        $user = Auth::guard('web')->user();

        if (! Hash::check($passwordString, $user->password)) {
            $user->update([
                'password' => Hash::make($passwordString),
            ]);

            return true;
        }

        return false;
    }
}
