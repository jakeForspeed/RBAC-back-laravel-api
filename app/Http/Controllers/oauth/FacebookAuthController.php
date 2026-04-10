<?php

namespace App\Http\Controllers\oauth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;

class FacebookAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function callback()
    {
        $facebookUser = Socialite::driver('facebook')->stateless()->user();

        $user = User::firstOrCreate(
            ['email' => $facebookUser->getEmail()],
            [
                'name' => $facebookUser->getName(),
                'password' => bcrypt(Str::random(24)),
            ]
        );

        if (!$user->hasRole('User')) {
            $user->assignRole('User');
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return redirect(config('app.frontend_url') . "/oauth-success?token=$token");
    }
}
