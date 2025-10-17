<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Answer;
use App\Models\Answers;
use App\Models\Period;
use App\Models\Questions;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung statistik utama
        $totalQuestions = Questions::count();
        $totalAnswers = Answers::count();
        $totalUsers = User::count();
        $ungradedAnswers = Answers::whereNull('score_independent')->count();

        // Ambil data untuk chart distribusi jawaban per cluster
        $clusterStats = Answers::join('questions', 'answers.question_id', '=', 'questions.id')
            ->selectRaw('questions.cluster, COUNT(answers.id) as total_answers')
            ->groupBy('questions.cluster')
            ->pluck('total_answers', 'cluster')
            ->toArray();

        // Ambil data untuk pie chart distribusi pertanyaan per cluster
        $questionDistribution = Questions::selectRaw('cluster, COUNT(*) as total')
            ->groupBy('cluster')
            ->pluck('total', 'cluster')
            ->toArray();

        // Ambil jawaban terbaru yang perlu dinilai (maksimal 10)
        $recentAnswers = Answers::with(['user', 'question'])
            ->whereNull('score_independent')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalQuestions',
            'totalAnswers',
            'totalUsers',
            'ungradedAnswers',
            'clusterStats',
            'questionDistribution',
            'recentAnswers'
        ));
    }

    public function user_dashboard()
    {
        // Ambil periode aktif
        $activePeriod = Period::where('status', 'active')->first();

        // Ambil semua pertanyaan
        $questions = Questions::all();

        // Ambil jawaban user yang sedang login
        $userAnswers = Answers::where('user_id', Auth::id())->get()->keyBy('question_id');

        // Hitung statistik
        $totalQuestions = $questions->count();
        $completedCount = $userAnswers->where('status_user', 'completed')->count();
        $inProgressCount = $userAnswers->where('status_user', 'in_progress')->count();

        // Hitung progress persentase
        $progressPercentage = $totalQuestions > 0 ? round(($completedCount / $totalQuestions) * 100) : 0;

        return view('userdashboard', compact(
            'activePeriod',
            'questions',
            'userAnswers',
            'totalQuestions',
            'completedCount',
            'inProgressCount',
            'progressPercentage'
        ));
    }
}
