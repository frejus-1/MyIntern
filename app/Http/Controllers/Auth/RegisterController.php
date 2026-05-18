<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Stagiaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpCodeMail;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // ... (votre validation reste la même)

        // Génération d'un code à 6 chiffres
        $otpCode = rand(100000, 999999);

        $user = User::create([
            'name' => $request->nom . ' ' . $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'number_phone' => $request->number_phone,
            'verification_code' => $otpCode, // Assure-toi d'avoir ajouté cette colonne en base
        ]);

        Stagiaire::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'number_phone' => $request->number_phone,
            'email' => $request->email,
            'niveau' => $request->niveau,
            'statut' => 'en attente',
            'user_id' => $user->id
        ]);

        // Ici, vous devrez envoyer l'email manuellement avec le code $otpCode
        Mail::to($user->email)->send(new OtpCodeMail($otpCode, 'Confirmation de votre inscription'));
        Auth::login($user);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => route('verification.notice')
            ]);
        }

        return redirect()->route('verification.notice');
    }
}
