<?php

namespace App\Http\Controllers;

use App\Models\OtpVerification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function sendOtp(Request $request): RedirectResponse
    {
        $email = $request->validate(['email' => 'required|email|max:255'])['email'];
        $code = (string) random_int(100000, 999999);

        OtpVerification::updateOrCreate(
            ['email' => $email],
            ['code' => Hash::make($code), 'expires_at' => now()->addMinutes(5)],
        );

        Mail::raw("Your login OTP is {$code}. It expires in 5 minutes.", function (Message $message) use ($email) {
            $message->to($email)->subject('Your login OTP');
        });

        $request->session()->put('otp_email', $email);

        return redirect()->route('otp.show')->with('success', 'An OTP has been sent to your email.');
    }

    public function showOtp(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('otp_email')) {
            return redirect()->route('login');
        }

        return view('auth.verify', ['email' => $request->session()->get('otp_email')]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate(['code' => 'required|digits:6']);

        $email = $request->session()->get('otp_email');
        $otp = OtpVerification::where('email', $email)->first();

        if (! $otp || $otp->expires_at->isPast() || ! Hash::check($request->input('code'), $otp->code)) {
            return back()->withErrors(['code' => 'The OTP is invalid or has expired.']);
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => Str::before($email, '@'), 'email_verified_at' => now()],
        );

        $otp->delete();
        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('otp_email');

        return redirect()->intended(route('home'))->with('success', 'You are now logged in.');
    }

    public function profile(Request $request): View
    {
        return view('profile', ['user' => $request->user()]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been logged out.');
    }
}
