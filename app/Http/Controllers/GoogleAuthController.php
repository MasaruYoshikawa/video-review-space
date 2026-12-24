<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\GroupInvitationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $googleId = $googleUser->getId();
            $email = $googleUser->getEmail();

            $user = User::where('google_id', $googleId)->first()
                ?? User::where('email', $email)->first();

            if (! $user) {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $email,
                    'google_id' => $googleId,
                ]);
            } elseif (! $user->google_id) {
                $user->google_id = $googleId;
            }

            if (! $user->email_verified_at) {
                $user->email_verified_at = now();
            }
            $user->save();

            app(GroupInvitationService::class)->attachPendingInvitationsForUser(
                $user,
                $request->session()->pull('pending_group_invite_token')
            );

            Auth::login($user);
            $request->session()->regenerate();

            return Auth::user()->tnsConsented
                ? redirect()->intended(route('dashboard'))
                : redirect()->route('tns.index');
        } catch (\Throwable $th) {
            Log::error('Google OAuth callback failed.', ['exception' => $th]);

            return redirect()->route('login')
                ->with('status', __('Google login failed. Please try again.'));
        }
    }
}
