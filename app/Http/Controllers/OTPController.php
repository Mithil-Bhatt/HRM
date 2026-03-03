<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\LoginOtpMail;

class OTPController extends Controller
{
    /**
     * Show OTP verification form
     */
    public function show()
    {
        if (!session()->has('otp_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.verify-otp');
    }



    /**
     * Verify OTP
     */
    public function verify(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $userId = session('otp_user_id');

        if (!$userId) {
            return redirect()->route('login')
                ->withErrors(['otp' => 'Session expired. Please login again.']);
        }

        $user = User::find($userId);

        if (!$user) {
            return redirect()->route('login');
        }

        // OTP missing
        if (!$user->otp || !$user->otp_expires_at) {
            return back()->withErrors(['otp' => 'OTP not found. Please resend.']);
        }

        // OTP expired
        if (now()->greaterThan($user->otp_expires_at)) {
            return back()->withErrors(['otp' => 'OTP expired. Please resend.']);
        }

        // OTP mismatch
        if ((string) $user->otp !== (string) $request->otp) {
            return back()->withErrors(['otp' => 'Invalid OTP']);
        }

        // ✅ OTP VERIFIED
        $user->update([
            'is_verified' => true,
            'otp' => null,
            'otp_expires_at' => null,
        ]);

        Auth::login($user);
        session()->forget('otp_user_id');
        session()->regenerate();

        return redirect('/dashboard')->with('success', 'Login verified successfully');
    }


    /**
     * Resend OTP
     */
    public function resend()
    {
        $user = User::find(session('otp_user_id'));

        if (!$user) {
            return redirect()->route('login');
        }

        $otp = (string) random_int(100000, 999999);

        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes(5);
        $user->save();

        Mail::to($user->email)->send(new LoginOtpMail($otp));

        return back()->with('success', 'New OTP sent');
    }



    /**
     * Generate OTP for user (call this after login)
     */
    public static function generateOtpForUser(User $user, int $minutes = 5)
    {
        $otp = rand(100000, 999999);
        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes($minutes),
            'is_verified' => 0,
        ]);

        #    dd([
        #       'created_at' => now()->toDateTimeString(),
        #      'expires_at' => $user->fresh()->otp_expires_at->toDateTimeString(),
        # ]);


        // Optional: send email
        // Mail::to($user->email)->send(new LoginOtpMail($otp));

        // Store user id in session for verification
        session(['otp_user_id' => $user->id]);

        return $otp;
    }
}
