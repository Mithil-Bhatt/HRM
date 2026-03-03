<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Mail;
use App\Mail\LoginOtpMail;


class EnsureOtpVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && !auth()->user()->is_verified) {

        // Allow OTP routes
        if ($request->routeIs('otp.form') || $request->routeIs('otp.verify') || $request->routeIs('otp.resend')) {
            return $next($request);
        }

        // Block everything else until OTP verified
        return redirect()->route('otp.form');
    }


    return $next($request);
    }
}
