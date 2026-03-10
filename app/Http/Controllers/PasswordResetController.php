<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;

class PasswordResetController extends Controller
{
    public function showForgotPassword()
    {
        return view('Auth.forgot-password');
    }

    public function sendOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email is required',
            'email.email' => 'Please enter a valid email',
            'email.exists' => 'Email not found in our records',
        ]);

        $email = $request->email;

        // Generate OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store OTP in cache (valid for 10 minutes)
        Cache::put('otp_' . $email, $otp, now()->addMinutes(10));

        // Send OTP via email
        try {
            Mail::send('Auth.otp-email', ['otp' => $otp, 'email' => $email], function ($message) use ($email) {
                $message->to($email)->subject('Your Password Reset OTP');
            });
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Failed to send OTP. Please try again.']);
        }

        return redirect()->route('verify.otp')->with('email', $email)->with('success', 'OTP sent to your email!');
    }

    public function showVerifyOTP(Request $request)
    {
        $email = $request->query('email') ?? session('email');
        return view('Auth.verify-otp', ['email' => $email]);
    }

    public function verifyOTP(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string|size:6',
        ], [
            'otp.required' => 'OTP is required',
            'otp.size' => 'OTP must be 6 digits',
        ]);

        $email = $request->email;
        $otp = $request->otp;

        // Get OTP from cache
        $storedOtp = Cache::get('otp_' . $email);

        if (!$storedOtp) {
            return back()->withErrors(['otp' => 'OTP has expired. Please request a new one.']);
        }

        if ($storedOtp !== $otp) {
            return back()->withErrors(['otp' => 'Invalid OTP']);
        }

        // OTP is valid - delete it and proceed to reset password
        Cache::forget('otp_' . $email);
        session(['reset_email' => $email]);

        return redirect()->route('reset.password')->with('success', 'OTP verified! You can now reset your password.');
    }

    public function showResetPassword()
    {
        if (!session('reset_email')) {
            return redirect()->route('forgot.password');
        }

        return view('Auth.reset-password', ['email' => session('reset_email')]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 6 characters',
            'password.confirmed' => 'Passwords do not match',
        ]);

        $email = $request->email;
        if ($email !== session('reset_email')) {
            return redirect()->route('forgot.password')->withErrors(['email' => 'Session expired. Please try again.']);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'User not found']);
        }

        $user->update(['password' => Hash::make($request->password)]);
        session()->forget('reset_email');

        return redirect()->route('login')->with('success', 'Password reset successfully! Please login with your new password.');
    }
}
