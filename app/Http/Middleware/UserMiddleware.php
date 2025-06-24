<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if ($user && !$user->hasRole('user')) {
            //return redirect()->route('profile.edit')->withErrors('У вас нет доступа к этой странице.');
            return redirect()->route('profile.edit')->with('success', __('messages.verify_email'));
        }

        return $next($request);
    }
}
