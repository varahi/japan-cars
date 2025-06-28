<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($request->user()->hasVerifiedEmail()) {
            //return redirect()->intended(route('profile.profile', absolute: false).'?verified=1')->with('verified', true);
            return Redirect::route('profile.profile')->with('success', __('messages.email_verified'));
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
            $user->assignRole('user');
        }

        return Redirect::route('profile.profile')->with('success', __('messages.email_verified'));
        //return redirect()->intended(route('profile.profile', absolute: false).'?verified=1');
    }
}
