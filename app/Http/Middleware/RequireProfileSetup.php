<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireProfileSetup
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            $user->ensureProfileSetupDeadline();
        }

        if ($user && $user->needsProfileSetup()) {
            $expired = $user->profile_setup_expires_at->isPast();

            if ($expired || !$request->session()->get('profile_setup_skipped', false)) {
                return redirect()->route('profile.setup')->with(
                    $expired ? 'error' : 'success',
                    $expired
                        ? 'Your profile setup period has ended. Complete your profile to restore dashboard access.'
                        : 'Please update your profile to complete your account setup.'
                );
            }
        }

        return $next($request);
    }
}
