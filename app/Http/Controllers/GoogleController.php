<?php

namespace App\Http\Controllers;

use App\Jobs\KirimEmailSelamatDatang;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Mail\LoginBaruMail;
use Illuminate\Support\Facades\Mail;


class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')
            ->with(['hd' => 'mail.ugm.ac.id'])
            ->redirect();
    }

    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        $email = $googleUser->getEmail();

        if (! str_ends_with($email, '@mail.ugm.ac.id')) {
            return redirect()->route('login')
                ->with('error', 'Hanya email kampus (@mail.ugm.ac.id) yang diizinkan login.');
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();



        $userBaru = false;

        if (! $user) {
            $user = User::create([
                'name'              => $googleUser->getName(),
                'email'             => $googleUser->getEmail(),
                'google_id'         => $googleUser->getId(),
                'avatar'            => $googleUser->getAvatar(),
                'level'             => 'user', // sesuaikan dengan kolom level kamu
                'email_verified_at' => now(),
            ]);
            $userBaru = true;
        } else {

            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
            ]);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        Mail::to($user->email)->send(new LoginBaruMail(
            $user,
            now()->format('d M Y H:i:s'),
            $request->ip(),
        ));

        if ($userBaru) {
            KirimEmailSelamatDatang::dispatch($user);

            $admin = User::where('level', 'admin')->first();
            $admin?->notify(new UserBaruNotification($user));
        }

        return redirect()->intended(route('buku.index'))
            ->with('success', 'Selamat datang, ' . $user->name . '!');
    }
}
