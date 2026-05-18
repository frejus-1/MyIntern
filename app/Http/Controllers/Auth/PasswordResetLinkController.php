<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpCodeMail;
use Carbon\Carbon;

class PasswordResetLinkController extends Controller
{
    /**
     * Afficher la page forgot password
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Envoyer le code OTP
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        $email = $request->email;

        // 🔒 ANTI-SPAM
        $existing = DB::table('password_reset_codes')
            ->where('email', $email)
            ->first();

        if ($existing && Carbon::parse($existing->updated_at)->addSeconds(30)->isFuture()) {
            return back()->withInput()->withErrors([
                'email' => 'Veuillez attendre 30 secondes avant de demander un nouveau code.'
            ]);
        }

        // 🔢 Générer code
        $code = rand(100000, 999999);

        // 💾 Sauvegarder (On utilise updateOrInsert pour plus de fluidité)
        DB::table('password_reset_codes')->updateOrInsert(
            ['email' => $email],
            [
                'code' => $code,
                'attempts' => 0,
                'expires_at' => Carbon::now()->addMinutes(15), // Alignement sur 15 min
                'updated_at' => now(),
                'created_at' => $existing ? $existing->created_at : now(),
            ]
        );

        // 📩 Envoyer email
        Mail::to($email)->send(new OtpCodeMail($code));

        // 🔥 CRUCIAL : On stocke l'email en session persistante
        session()->put('reset_email', $email);

        // ✅ Redirection vers la route de vérification
        return redirect()
            ->route('password.verify')
            ->with('status', 'Un code de vérification a été envoyé à ' . $email);
    }
}
