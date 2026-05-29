<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Answer;
use App\Models\Result;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\RateLimiter;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\QcmResultMail;

class QcmController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (!$user || !$user->stagiaire) {
            abort(403, 'Accès refusé');
        }

        $niveau = $user->stagiaire->niveau; // 👈 Récupération du niveau actuel

        // 🔍 MODIFICATION : On cherche le dernier résultat lié UNIQUEMENT à ce niveau
        $lastResult = Result::where('user_id', $user->id)
            ->where('niveau', $niveau) // 👈 Filtre par niveau
            ->latest()
            ->first();

        if ($lastResult) {
            // ✅ A déjà validé CE niveau → bloqué définitivement pour ce niveau
            if ($lastResult->score >= 80) {
                return redirect()->route('dashboard')
                    ->with('error', 'Vous avez déjà validé le test pour ce niveau avec un score suffisant.');
            }

            // ⏳ A échoué à CE niveau aujourd'hui → doit attendre demain
            if ($lastResult->created_at->isToday()) {
                $demain = $lastResult->created_at->addDay()->startOfDay()->format('d/m/Y à H:i');
                return redirect()->route('dashboard')
                    ->with('error', "Score insuffisant pour ce niveau. Vous pourrez repasser le test le {$demain}.");
            }
        }

        $map = [
            'Première année'  => ['HTML', 'CSS', 'JS', 'MySQL'],
            'Deuxième année'  => ['PHP', 'Laravel', 'Java', 'MySQL'],
            'Troisième année' => ['Laravel', 'Architecture', 'JavaScript']
        ];

        $technologies = $map[$niveau] ?? ['HTML'];

        $questions = collect();

        foreach ($technologies as $tech) {
            $qs = Question::where('niveau', $niveau)
                ->where('technologie', $tech)
                ->with('answers')
                ->inRandomOrder()
                ->take(5)
                ->get();

            $questions = $questions->merge($qs);
        }

        $questions = $questions->shuffle()->take(15);

        Session::put('qcm_questions', $questions->pluck('id')->toArray());
        Session::put('qcm_start', now());

        return view('qcm.index', compact('questions'));
    }

    public function submit(Request $request)
    {
        $user = auth()->user();

        if (!Session::has('qcm_questions') || !Session::has('qcm_start')) {
            return redirect()->route('qcm.index')
                ->withErrors(['error' => 'Session invalide, veuillez recommencer le test']);
        }

        $questionsAllowed = Session::get('qcm_questions');
        $start = Session::get('qcm_start');

        // ⛔ temps limite : 5 minutes
        if (Carbon::parse($start)->diffInMinutes(now()) > 5) {
            Session::forget(['qcm_questions', 'qcm_start']);

            return redirect()->route('qcm.index')
                ->withErrors(['error' => 'Temps dépassé. Votre test a été soumis automatiquement.']);
        }

        // ⛔ anti brute force
        if (RateLimiter::tooManyAttempts('qcm-' . $user->id, 3)) {
            abort(429, 'Trop de tentatives');
        }

        RateLimiter::hit('qcm-' . $user->id);

        $total   = 0;
        $correct = 0;

        foreach ($request->answers ?? [] as $question_id => $answer_id) {

            if (!in_array($question_id, $questionsAllowed)) {
                continue;
            }

            $answer = Answer::where('id', $answer_id)
                ->where('question_id', $question_id)
                ->first();

            if ($answer && $answer->is_correct) {
                $correct++;
            }

            $total++;
        }

        $score = $total > 0 ? ($correct / $total) * 100 : 0;

        // 🔍 MODIFICATION : On enregistre le niveau actuel avec le résultat
        $result = Result::create([
            'user_id'         => $user->id,
            'niveau'          => $user->stagiaire->niveau, // 👈 Sauvegarde du niveau lié au score
            'score'           => $score,
            'correct_answers' => $correct,
            'total_questions' => $total
        ]);

        if ($score >= 80 && $user->stagiaire) {
            $user->stagiaire->update(['statut' => 'actif']);
        }

        // 🧹 CLEAN SESSION + RATE LIMITER
        Session::forget(['qcm_questions', 'qcm_start']);
        RateLimiter::clear('qcm-' . $user->id);

        try {
            Mail::to($user->email)->send(
                new QcmResultMail($user, $score, $correct, $total)
            );
        } catch (\Exception $e) {
        }

        return redirect()->route('qcm.result', $result->id);
    }

    public function result($id)
    {
        $result = Result::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('qcm.result', [
            'score'   => $result->score,
            'correct' => $result->correct_answers,
            'total'   => $result->total_questions
        ]);
    }
}
