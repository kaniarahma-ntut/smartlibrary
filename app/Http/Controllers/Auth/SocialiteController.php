<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SocialiteController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->user();

        $user = User::withTrashed()->firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'google_id' => $googleUser->getId(),
                'nama_lengkap' => $googleUser->getName(),
                'foto_profil' => $googleUser->getAvatar(),
                'role' => 'anggota', // default
            ]
        );

        if ($user->trashed()) {
            $user->restore();
        }

        Auth::login($user, true);

        // Redirect based on role
        return match($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'pustakawan' => redirect()->route('pustakawan.dashboard'),
            default => redirect()->route('anggota.dashboard'),
        };
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
