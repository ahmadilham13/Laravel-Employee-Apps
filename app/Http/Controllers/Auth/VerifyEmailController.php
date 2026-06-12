<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Auth\Access\AuthorizationException;

class VerifyEmailController extends Controller
{
    /**
     * Mark the user's email address as verified.
     */
    public function __invoke(Request $request, $id, $hash): RedirectResponse
    {
        $user = User::findOrFail($id);

        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            throw new AuthorizationException;
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('login', absolute: false).'?verified=1');
        }

        $verified = false;
        \App\Models\User::withoutEvents(function () use ($user, &$verified) {
            if ($user->markEmailAsVerified()) {
                $user->update(['status' => 'active']);
                $verified = true;
            }
        });

        if ($verified) {
            // Manually create the activity log without a causer (System)
            activity()
                ->performedOn($user)
                ->event('updated')
                ->withProperties([
                    'attributes' => [
                        'email_verified_at' => $user->email_verified_at,
                        'status' => 'active'
                    ]
                ])
                ->log('updated');

            event(new Verified($user));
        }

        return redirect()->intended(route('login', absolute: false).'?verified=1');
    }
}
