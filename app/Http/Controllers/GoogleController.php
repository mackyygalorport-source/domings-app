<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use function Illuminate\Support\now;

class GoogleController extends Controller
{
    public function googleRedirect()
    {
        // Always show Google account chooser
        return Socialite::driver('google')
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function googleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $th) {
            return redirect()->route('view.login');
        }

        $user = User::updateOrCreate(
            [
                'email' => $googleUser->getEmail(),
            ],
            [
                'name' => $googleUser->getName(),
                'google_id' => $googleUser->getId(),
                'is_verified' => true,
                
                'email_verified_at' => now(),
                'password' => Hash::make(Str::random(15)),
            ]);

        Auth::login($user, true);
        $request->session()->regenerateToken();

        return redirect()->route('view.mailbox');
    }
}
