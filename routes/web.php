<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordOtpController;
use App\Http\Controllers\QcmController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\PresenceController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use Illuminate\Foundation\Auth\EmailVerificationRequest; // Import nécessaire
use Illuminate\Http\Request; // Import nécessaire
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Mail\OtpCodeMail;
use App\Http\Controllers\DossierController;

Route::get('/', function () {
    return view('welcome');
});

// ---------------------------------------------------------
// 📧 SYSTÈME OTP (INSCRIPTION & LOGIN)
// ---------------------------------------------------------
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->name('verification.notice'); // Supprimé le middleware 'auth' pour permettre au login d'y accéder

Route::post('/email/verify-code', function (Illuminate\Http\Request $request) {
    $request->validate([
        'code' => 'required|string|size:6',
    ]);

    // On cherche l'utilisateur soit connecté (inscription), soit via la session (login)
    $userId = session('login_attempt_id');
    $user = $userId ? App\Models\User::find($userId) : auth()->user();

    if (!$user) {
        return redirect()->route('login')->withErrors(['email' => 'Session expirée.']);
    }

    // Vérification du code
    if ($request->code === $user->verification_code) {
        $user->forceFill([
            'email_verified_at' => now(),
            'verification_code' => null,
        ])->save();

        // Si c'était une tentative de login, on connecte l'utilisateur maintenant
        if ($userId) {
            Auth::login($user);
            session()->forget('login_attempt_id');
        }

        return redirect('/dashboard')->with('success', 'Bienvenue !');
    }

    return back()->withErrors(['code' => 'Le code de vérification est incorrect.']);
})->name('verification.verify.code')->middleware('throttle:5,1');

// Route pour renvoyer le code
Route::post('/email/verification-notification', function (Illuminate\Http\Request $request) {
    $userId = session('login_attempt_id');
    $user = $userId ? App\Models\User::find($userId) : auth()->user();

    if ($user) {
        $otpCode = rand(100000, 999999);
        $user->update(['verification_code' => $otpCode]);

        // Utilisation de ton Mailable existant
        Mail::to($user->email)->send(new App\Mail\OtpCodeMail($otpCode, 'Votre nouveau code de vérification'));

        return back()->with('status', 'Un nouveau code a été envoyé !');
    }

    return redirect()->route('login');
})->name('verification.send')->middleware('throttle:3,1');

// 📄 PAGES FOOTER
Route::view('/about', 'pages.about')->name('about');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/legal', 'pages.legal')->name('legal');

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordOtpController::class, 'sendCode'])->name('password.email');
    Route::get('/verify-code', [PasswordOtpController::class, 'showVerifyForm'])->name('password.verify');
    Route::post('/verify-code-ajax', [PasswordOtpController::class, 'verifyCodeAjax'])->name('password.verify.ajax');
    Route::post('/verify-code', [PasswordOtpController::class, 'verifyCode'])->middleware('throttle:5,1')->name('password.verify.post');
    Route::post('/resend-code', [PasswordResetLinkController::class, 'store'])->name('password.resend');

    // Inscription & Login
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 🔒 ROUTES PROTÉGÉES PAR AUTH + VERIFIED (L'utilisateur doit avoir validé son mail)
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/qcm', [QcmController::class, 'index'])->name('qcm.index');
    Route::post('/qcm', [QcmController::class, 'submit'])->name('qcm.submit');
    Route::get('/qcm/result/{id}', [QcmController::class, 'result'])->name('qcm.result');

    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->role === 'admin') return redirect('/admin/dashboard');
        if (!$user->stagiaire) abort(403, 'Profil stagiaire introuvable');

        $dossier = \App\Models\Dossier::where('user_id', $user->id)->latest()->first();

        return view('dashboard', compact('dossier'));
    })->name('dashboard');
    Route::post('/presence', [PresenceController::class, 'store'])->name('presence.store');
    Route::get('/mes-presences', [PresenceController::class, 'index'])->name('presence.index');
    Route::post('/rapport', [RapportController::class, 'store'])->name('rapport.store');
    Route::post('/rapport-pdf', [RapportController::class, 'uploadPdf'])->name('rapport.pdf');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/archive', [ProfileController::class, 'archive'])->name('archive');
});
Route::get('/dossier', [DossierController::class, 'index'])->name('dossier.index');
Route::post('/dossier/store', [DossierController::class, 'store'])->name('dossier.store');

// Routes sans restriction "verified" mais avec "auth"
Route::post('/autosave-qcm', function (Illuminate\Http\Request $request) {
    if (!session()->has('qcm_questions')) return response()->json(['error' => 'Session invalide'], 403);
    session(['qcm_autosave' => $request->answers]);
    return response()->json(['ok' => true]);
})->middleware('auth');
Route::get('/mon-dossier', [DossierController::class, 'show'])->name('dossier.show');
Route::get('/rapport/{id}', [RapportController::class, 'show'])->name('rapport.show');

// 🛠️ ADMIN SPACE
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dossiers/tous', [AdminController::class, 'dossiersTous'])->name('dossiers.tous');
    Route::get('/dossiers/en-attente', [AdminController::class, 'dossiersEnAttente'])->name('dossiers.attente');
    Route::get('/dossiers/acceptes', [AdminController::class, 'dossiersAcceptes'])->name('dossiers.acceptes');
    Route::get('/dossiers/refuses', [AdminController::class, 'dossiersRefuses'])->name('dossiers.refuses');
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/data', [AdminController::class, 'dashboardData'])->name('dashboard.data');
    Route::get('/inscriptions', [AdminController::class, 'inscriptions'])->name('inscriptions');
    Route::get('/inscriptions/{id}', [AdminController::class, 'showStagiaire'])->whereNumber('id')->name('inscriptions.show');
    Route::post('/inscriptions/{id}/activer', [AdminController::class, 'activerStagiaire'])->whereNumber('id')->name('inscriptions.activer');
    Route::post('/inscriptions/{id}/desactiver', [AdminController::class, 'desactiverStagiaire'])->whereNumber('id')->name('inscriptions.desactiver');
    Route::get('/presences', [AdminController::class, 'presences'])->name('presences');
    Route::get('/presences/archive', [AdminController::class, 'archivePresences'])->name('presences.archive');
    Route::get('/presences/{id}', [AdminController::class, 'presenceByUser'])->whereNumber('id')->name('presences.user');
    Route::get('/rapports', [AdminController::class, 'rapports'])->name('rapports');
    Route::get('/rapports/{id}', [AdminController::class, 'showRapport'])->whereNumber('id')->name('rapports.show');
    Route::get('/rapports/{id}/download', [AdminController::class, 'downloadPdf'])->whereNumber('id')->name('rapports.download');
    Route::post('/rapports/{id}/valider', [AdminController::class, 'validerRapport'])->whereNumber('id')->name('rapports.valider');
    Route::post('/rapports/{id}/rejeter', [AdminController::class, 'rejeterRapport'])->whereNumber('id')->name('rapports.rejeter');
    Route::get('/scores', [AdminController::class, 'scores'])->name('scores');
    Route::get('/stats-qcm', [AdminController::class, 'statsQcm'])->name('stats.qcm');
    Route::delete('inscriptions/{id}', [AdminController::class, 'deleteStagiaire'])->name('inscriptions.delete');
    Route::delete('rapports/{id}', [AdminController::class, 'deleteRapport'])->name('rapports.delete');
    Route::get('/archive', [AdminController::class, 'archive'])->name('archive');
});

Route::prefix('admin/archive')->group(function () {
    Route::post('/user/{id}/restore', [AdminController::class, 'restoreUser'])->name('admin.archive.restore.user');
    Route::delete('/user/{id}', [AdminController::class, 'forceDeleteUser'])->name('admin.archive.forceDelete.user');
    Route::post('/rapport/{id}/restore', [AdminController::class, 'restoreRapport'])->name('admin.archive.restore.rapport');
    Route::delete('/rapport/{id}', [AdminController::class, 'forceDeleteRapport'])->name('admin.archive.forceDelete.rapport');
});
