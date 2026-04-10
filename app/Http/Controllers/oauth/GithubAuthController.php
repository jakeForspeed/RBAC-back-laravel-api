<?php

namespace App\Http\Controllers\oauth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Socialite\Socialite;
use Pest\Support\Str;

class GithubAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('github')->redirect();
    }

    public function callback()
    {
        $githubUser = Socialite::driver('github')->user();

        $email = $githubUser->getEmail()
            ?? $githubUser->getId().'@github.com';

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $githubUser->getName() ?? $githubUser->getNickname(),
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
