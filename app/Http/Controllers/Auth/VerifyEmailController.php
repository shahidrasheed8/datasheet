<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\NewUserAwaitingApproval;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(RouteServiceProvider::HOME.'?verified=1');
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
            $this->alertAdministrators($request->user());
        }

        return redirect()->intended(RouteServiceProvider::HOME.'?verified=1');
    }

    /**
     * The address is confirmed, so the account can now be validated.
     */
    private function alertAdministrators(User $user): void
    {
        $admins = config('admin.admin_emails');

        // Already approved: an existing user who only changed their address.
        if (! $admins || $user->isApproved()) {
            return;
        }

        // A mail problem must not break verification; the account still shows on /admin.
        rescue(fn () => Notification::route('mail', $admins)->notify(new NewUserAwaitingApproval($user)));
    }
}
