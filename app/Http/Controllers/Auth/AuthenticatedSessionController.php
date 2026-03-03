<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;
use App\Mail\LoginOtpMail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;



class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
public function store(LoginRequest $request)
{
    $request->authenticate();
    $request->session()->regenerate();

    $user = auth()->user();

    // Reset is_verified on every fresh login
    $user->update([
        'is_verified' => false,
        'otp' => null,
        'otp_expires_at' => null,
    ]);

    // Now generate OTP
    $otp = random_int(100000, 999999);

    $user->update([
        'otp' => $otp,
        'otp_expires_at' => now()->addMinutes(10),
    ]);

    session(['otp_user_id' => $user->id]);

    Mail::to($user->email)->send(new LoginOtpMail($otp));

    // Do NOT logout here
    return redirect()->route('otp.form')->with('success', 'OTP sent to your email');
}





    /**
     * Destroy an authenticated session.
     */
   public function destroy(Request $request): RedirectResponse
{
    if (Auth::guard('web')->check()) {
        $user = Auth::guard('web')->user();
        $user->update(['is_verified' => false]); // reset OTP verification
    }

    Auth::guard('web')->logout();

    // Clear OTP session
    session()->forget('otp_user_id');

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
}

}
