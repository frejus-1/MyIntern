<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Mail\OtpCodeMail;
use Illuminate\Support\Facades\Mail;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // 1. Vérifier si les identifiants sont corrects (sans connecter)
        if (Auth::validate($credentials)) {
            $user = User::where('email', $request->email)->first();

            // 🛡️ EXCEPTION POUR L'ADMIN
            if ($user->role === 'admin') {
                Auth::login($user); // Connexion immédiate
                $request->session()->regenerate();

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => true,
                        'redirect' => '/admin/dashboard'
                    ]);
                }
                return redirect('/admin/dashboard');
            }

            // 🔒 FLUX NORMAL POUR LES STAGIAIRES (OTP)
            $otpCode = rand(100000, 999999);
            $user->update(['verification_code' => $otpCode]);

            Mail::to($user->email)->send(new OtpCodeMail($otpCode, 'Votre code de connexion'));

            session(['login_attempt_id' => $user->id]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'redirect' => route('verification.notice')
                ]);
            }

            return redirect()->route('verification.notice');
        }

        // ❌ ERREUR IDENTIFIANTS
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Email ou mot de passe incorrect'
            ], 401);
        }

        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect'
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
