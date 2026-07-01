<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('google_id', $googleUser->id)
                ->orWhere('email', $googleUser->email)
                ->first();

            if (!$user) {
                $user = User::create([
                    'name'              => $googleUser->name,
                    'email'             => $googleUser->email,
                    'google_id'         => $googleUser->id,
                    'avatar'            => $googleUser->avatar,
                    'email_verified_at' => now(),
                    'role'              => 'customer',
                ]);
            } else {
                $user->update([
                    'google_id' => $googleUser->id,
                    'avatar'    => $user->avatar ?? $googleUser->avatar,
                ]);
            }

            Auth::login($user, true);

            return $this->redirectBasedOnRole($user);
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Login dengan Google gagal. Silakan coba lagi.');
        }
    }

    private function redirectBasedOnRole(User $user)
    {
        return match($user->role) {
            'admin'       => redirect()->route('admin.dashboard'),
            'tour_leader' => redirect()->route('tourleader.dashboard'),
            default       => redirect()->route('customer.dashboard'),
        };
    }
}
