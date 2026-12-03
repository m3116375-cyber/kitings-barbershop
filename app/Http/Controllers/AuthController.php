<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'E-mail atau password salah.']);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->isPelanggan() && ! $user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        return redirect()->intended($user->homeUrl());
    }
    
    public function showRegister()
    
    {
        return view('auth.register');
        
        }
        
        public function register(Request $request)
        
        {
            $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            
            ]);
            
            $user = User::create($data + [
                'role' => User::ROLE_PELANGGAN,
                ]);
                
                try {
                    event(new Registered($user));
                    } catch (\Throwable $e) {
                        report($e);
                        
                        
                        Auth::login($user);
                        $request->session()->regenerate();
                        
                        return redirect()->route('verification.notice')
                        
                        ->with('warning', 'Registrasi berhasil, tetapi e-mail verifikasi belum terkirim. Silakan tekan "Kirim Ulang Tautan Verifikasi".');
                        
                        }
                        Auth::login($user);
                        
                        
                        $request->session()->regenerate();
                        
                        
                        return redirect()->route('verification.notice')
                        
                        ->with('success', 'Registrasi berhasil. Silakan periksa email untuk verifikasi akun.');
                        
                        }

    public function verifyNotice(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect($request->user()->homeUrl());
        }

        return view('auth.verify-email');
    }

    public function verifyEmail(EmailVerificationRequest $request)
    {
        $request->fulfill();

        return redirect($request->user()->homeUrl())
            ->with('success', 'E-mail berhasil diverifikasi. Selamat datang!');
    }

    public function resendVerification(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect($request->user()->homeUrl());
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with(
            'success',
            'Tautan verifikasi baru telah dikirim ke '.$request->user()->email.'.'
        );
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
