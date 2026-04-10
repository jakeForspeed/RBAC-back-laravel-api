<?php

namespace App\Http\Controllers\oauth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        $googleUser = Socialite::driver('google')->user();
        // Here you can handle the user information and create or log in the user in your application
        // For example, you can check if the user already exists in your database and log them in
        // Or you can create a new user record if they don't exist

        // After handling the user information, you can redirect them to the desired page

        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'password' => bcrypt(Str::random(24)), // You can set a default password or generate a random one
            ]
        );

        if (!$user->hasRole('User')) { // Assign the 'user' role to the newly created user
            $user->assignRole('User');
        }


        $token = $user->createToken('api-token')->plainTextToken;

        return redirect(config('app.frontend_url') . "/oauth-success?token=$token");


    }
}
