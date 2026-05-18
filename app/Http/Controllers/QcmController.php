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

        if (Result::where('user_id', $user->id)->exists()) {
            return redirect()->route('dashboard')
                ->with('error', 'Vous avez déjà passé le test');
        }

        $niveau = $user->stagiaire->niveau;

        $map = [
            'Première année' => ['HTML', 'CSS', 'JS', 'MySQL'],
            'Deuxième année' => ['PHP', 'Laravel', 'Java', 'MySQL'],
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

        // 🔥 SESSION SECURE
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

        // ⛔ temps limite
        if (Carbon::parse($start)->diffInMinutes(now()) > 10) {
            Session::forget(['qcm_questions', 'qcm_start']);

            return redirect()->route('qcm.index')
                ->withErrors(['error' => 'Temps dépassé']);
        }

        // ⛔ anti brute force
        if (RateLimiter::tooManyAttempts('qcm-' . $user->id, 3)) {
            abort(429, 'Trop de tentatives');
        }

        RateLimiter::hit('qcm-' . $user->id);

        $total = 0;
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

        $result = Result::create([
            'user_id' => $user->id,
            'score' => $score,
            'correct_answers' => $correct,
            'total_questions' => $total
        ]);

        // 🔥 activation automatique
        if ($score >= 80 && $user->stagiaire) {
            $user->stagiaire->update([
                'statut' => 'actif'
            ]);
        }

        // 🧹 CLEAN SESSION
        Session::forget(['qcm_questions', 'qcm_start']);

        // 📩 EMAIL RESULTAT
        try {
            Mail::to($user->email)->send(
                new QcmResultMail($user, $score, $correct, $total)
            );
        } catch (\Exception $e) {
            // ne bloque pas le système si email échoue
        }

        // ✅ REDIRECTION PROPRE (IMPORTANT)
        return redirect()->route('qcm.result', $result->id);
    }

    public function result($id)
    {
        $result = Result::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('qcm.result', [
            'score' => $result->score,
            'correct' => $result->correct_answers,
            'total' => $result->total_questions
        ]);
    }
}
