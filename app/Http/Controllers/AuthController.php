<?php

namespace App\Http\Controllers;

use App\Mail\EmailVerification;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);


        // Generate OTP, cache it, and send ONE email
        $this->sendVerification($user);

        // Store email in session so OTP page knows whose code to verify
        session(['otp_email' => $user->email]);

        return redirect()->route('view.otp')->with('success', 'Registration successful! Please check your email for the OTP.');
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|string|email',
                'password' => 'required',
            ]);
    
            $user = User::where('email', $request->email)->first();
    
            if (! $user || ! Hash::check($request->password, $user->password)) {
                return back()->withErrors(['email' => 'Invalid credentials.']);
            }

            Auth::login($user);
    
    
            if ($user->is_verified){
                // Generate OTP, cache it, and send email
                $this->sendVerification($user);
                // Store email in session so OTP page knows whose code to verify
                session(['otp_email' => $user->email]);
                return redirect()->route('view.otp')->with('success', 'OTP sent to your email. Please verify to continue.');
            }
    
            return redirect()->route('view.mailbox')->with('success', 'Logged in successfully!');
        } catch (\Throwable $th) {
            return back()->withErrors(['error' => 'An error occurred during login. Please try again.']);
        }

    }

    private function sendVerification(User $user)
    {
        $otp = random_int(100000, 999999);

        // Cache OTP as STRING — important for strict comparison later
        Cache::put('otp_'.$user->email, (string) $otp, now()->addMinutes(10));
        Mail::to($user->email)->send(new EmailVerification($otp, $user->name));
    }

    public function verifyOTP(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        // Get email from session (set during register/login)
        $email = session('otp_email');

        if (! $email) {
            return redirect()->route('view.login')->withErrors(['email' => 'Session expired. Please log in again.']);
        }

        $cachedOtp = Cache::get('otp_'.$email);

        // Compare as strings to avoid type mismatch (e.g. 007 vs 7)
        if ($cachedOtp && $cachedOtp === (string) $request->otp) {
            Cache::forget('otp_'.$email);
            session()->forget('otp_email');

            // Log the user in after OTP is verified
            $user = User::where('email', $email)->first();
            Auth::login($user);

            return redirect()->route('view.mailbox')->with('success', 'OTP verified successfully! Welcome to your dashboard.');
        }

        return back()->withErrors(['otp' => 'Invalid or expired OTP. Please try again.']);
    }

    public function resendOTP(Request $request)
    {
        $email = session('otp_email');

        if (! $email) {
            return redirect()->route('view.login')->withErrors(['email' => 'Session expired. Please log in again.']);
        }

        $user = User::where('email', $email)->first();
        if (! $user) {
            return redirect()->route('view.login')->withErrors(['email' => 'User not found.']);
        }

        $this->sendVerification($user);

        return back()->with('success', 'A new OTP has been sent to your email.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('view.login')
            ->with('success', 'Logged out successfully.');
    }
}
