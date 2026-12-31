<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();
            
            $findUser = User::where('google_id', $user->id)
                           ->orWhere('email', $user->email)
                           ->first();

            if ($findUser) {
                // Update google_id if not set
                if (!$findUser->google_id) {
                    $findUser->update([
                        'google_id' => $user->id,
                        'avatar' => $user->avatar
                    ]);
                }
                
                Auth::login($findUser);
                
                return redirect()->intended(
                    $findUser->role === 'admin' ? route('admin.dashboard') : route('user.dashboard')
                );
            } else {
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'google_id' => $user->id,
                    'avatar' => $user->avatar,
                    'password' => Hash::make(Str::random(24)),
                    'role' => 'user', // Default role for social login
                    'point_balance' => 0,
                ]);

                Auth::login($newUser);

                return redirect()->route('user.dashboard');
            }
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Gagal login menggunakan Google.');
        }
    }
}
