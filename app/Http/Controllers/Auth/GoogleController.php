<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Currency;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return Redirect::route('login')->withErrors([
                'login' => 'Google sign-in failed. Please try again.',
            ]);
        }

        $user = User::updateOrCreate(
            ['email' => $google->getEmail()],
            [
                'name' => $google->getName() ?? $google->getNickname() ?? explode('@', $google->getEmail())[0],
                'google_id' => $google->getId(),
                'avatar' => $google->getAvatar(),
                'username' => User::where('email', $google->getEmail())->value('username')
                    ?? User::makeUniqueUsername($google->getNickname() ?? explode('@', $google->getEmail())[0]),
                'password' => bcrypt(\Illuminate\Support\Str::random(32)),
                'currency' => Currency::detectFromLocale(app()->getLocale()),
                'locale' => app()->getLocale(),
                'email_verified_at' => now(),
            ],
        );

        Auth::login($user);

        request()->session()->regenerate();

        return Redirect::route('dashboard');
    }
}