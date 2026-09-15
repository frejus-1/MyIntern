<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpCodeMail;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Carbon\Carbon;

class PasswordOtpController extends Controller
{
    /**
     * 📩 ENVOYER LE CODE OTP
     */
    public function sendCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $code = rand(100000, 999999);

        DB::table('password_reset_codes')->updateOrInsert(
            ['email' => $request->email],
            [
                'code' => $code,
                'attempts' => 0,
                'expires_at' => Carbon::now()->addMinutes(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        Mail::to($request->email)->send(new OtpCodeMail($code));

        // Stockage en session pour sécuriser le formulaire suivant
        session()->put('reset_email', $request->email);

        return redirect()->route('password.verify')
            ->with('status', 'Un code de vérification a été envoyé à votre adresse e-mail.');
    }

    /**
     * 📄 AFFICHER LA PAGE DE VÉRIFICATION
     */
    public function showVerifyForm()
    {
        if (!session()->has('reset_email')) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Session expirée, veuillez redemander un code.']);
        }

        return view('auth.verify-code');
    }

    /**
     * 🔍 VÉRIFICATION AJAX (Déclenche l'ouverture de l'onglet)
     */
    public function verifyCodeAjax(Request $request)
    {
        $record = DB::table('password_reset_codes')
            ->where('email', $request->email)
            ->first();

        if (!$record) {
            return response()->json(['success' => false, 'message' => 'Session introuvable.'], 404);
        }

        // Vérification limite tentatives
        if ($record->attempts >= 5) {
            return response()->json(['success' => false, 'message' => 'Trop de tentatives. Veuillez renvoyer un code.'], 429);
        }

        // Vérification expiration
        if (now()->gt($record->expires_at)) {
            return response()->json(['success' => false, 'message' => 'Ce code a expiré.'], 403);
        }

        // Vérification du code
        if ($record->code != $request->code) {
            DB::table('password_reset_codes')
                ->where('email', $request->email)
                ->increment('attempts');

            return response()->json(['success' => false, 'message' => 'Code de vérification incorrect.'], 401);
        }

        return response()->json(['success' => true]);
    }

    /**
     * 🔐 RÉINITIALISATION FINALE DU MOT DE PASSE
     */
    public function verifyCode(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'code'     => 'required|digits:6',
            'password' => 'required|min:8|confirmed',
        ], [
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
            'code.digits' => 'Le code doit contenir 6 chiffres.'
        ]);

        $record = DB::table('password_reset_codes')
            ->where('email', $request->email)
            ->where('code', $request->code)
            ->first();

        // Sécurité : On revérifie tout une dernière fois côté serveur
        if (!$record || now()->gt($record->expires_at)) {
            return back()->withErrors(['code' => 'Code invalide ou session expirée.']);
        }

        $user = User::where('email', $request->email)->first();

        if ($user) {
            // Mise à jour du mot de passe
            $user->update([
                'password' => Hash::make($request->password)
            ]);

            // Nettoyage de la base et de la session
            DB::table('password_reset_codes')->where('email', $request->email)->delete();
            session()->forget('reset_email');

            return redirect()->route('login')->with('success', 'Votre mot de passe a été réinitialisé avec succès.');
        }

        return back()->withErrors(['email' => 'Une erreur est survenue lors de la mise à jour.']);
    }
}
