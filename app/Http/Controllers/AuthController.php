<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
      /* -------------------- GOOGLE LOGIN -------------------- */

    public function redirectGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogle()
    {
        $googleUser = Socialite::driver('google')->user();

        // Check if user exists
        $user = User::where('email', $googleUser->email)->first();

        if (!$user) {
            // Create new user if not exists
            $user = User::create([
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'password' => bcrypt('google-login'), // dummy password
            ]);
        }

        Auth::login($user);

        return redirect('/dashboard');
    }

}
