<?php

namespace App\Http\Controllers;

use App\Models\Answers;
use App\Models\Pengajuan;
use App\Models\Period;
use App\Models\Questions;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class AnswerController extends Controller
{

    public function index()
    {
        $userId = Auth::id();

        $questions = Questions::orderBy('cluster')
            ->orderBy('id')
            ->get()
            ->groupBy('cluster');

        $answers = Answers::where('user_id', $userId)
            ->get()
            ->keyBy('question_id');

        $hasSubmitted = Answers::where('user_id', $userId)
            ->where('status_user', 'submitted')
            ->exists();

        $activePeriod = Period::where('status', 'active')->first();

        $totalQuestions = Questions::count();

        $completedCount = Answers::where('user_id', $userId)
            ->where('status_user', 'submitted')
            ->whereNotNull('score_independent')
            ->distinct('question_id')
            ->count('question_id');

        $inProgressCount = Answers::where('user_id', $userId)
            ->where('status_user', 'draft')
            ->whereNotNull('score_independent')
            ->distinct('question_id')
            ->count('question_id');

        $progressPercentage = $totalQuestions > 0
            ? round((($completedCount + $inProgressCount) / $totalQuestions) * 100)
            : 0;

        return view('answer.index', compact(
            'questions',
            'answers',
            'hasSubmitted',
            'activePeriod',
            'totalQuestions',
            'completedCount',
            'inProgressCount',
            'progressPercentage'
        ));
    }


    public function saveDraft(Request $request)
    {
        $data = $request->validate([
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.score_independent' => 'required|integer|min:1|max:5',
            'answers.*.answer_text' => 'nullable|string',
            'answers.*.url_link' => 'nullable|url'
        ]);

        // Ambil pengajuan terakhir user
        $pengajuan = Pengajuan::where('user_id', Auth::id())->latest()->first();
        if (!$pengajuan) {
            return response()->json(['message' => 'Pengajuan tidak ditemukan'], 404);
        }

        foreach ($data['answers'] as $answer) {
            Answers::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'question_id' => $answer['question_id'],
                ],
                [
                    'answer_text' => $answer['answer_text'] ?? null,
                    'score_independent' => $answer['score_independent'],
                    'url_link' => $answer['url_link'] ?? null,
                    'status_user' => 'draft',
                    'is_draft' => 'true',
                    'pengajuan_user_id' => $pengajuan->id,
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Draft berhasil disimpan',
            'data' => $data
        ], 200);
    }

    public function submitFinal(Request $request)
    {
        $data = $request->validate([
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.score_independent' => 'required|integer|min:1|max:5',
            'answers.*.answer_text' => 'nullable|string',
            'answers.*.url_link' => 'nullable|url'
        ]);

        $already = Answers::where('user_id', Auth::id())
            ->where('is_draft', 'false')
            ->where('status_user', 'submitted')
            ->exists();

        if ($already) {
            return response()->json(['message' => 'You have already submitted the form.'], 403);
        }

        $totalQuestions = Questions::count();
        if (count($data['answers']) < $totalQuestions) {
            return response()->json(['message' => 'Please answer all questions before submitting.'], 422);
        }

        $pengajuan = Pengajuan::where('user_id', Auth::id())->latest()->first();
        if (!$pengajuan) {
            return response()->json(['message' => 'Pengajuan tidak ditemukan'], 404);
        }

        foreach ($data['answers'] as $answer) {
            Answers::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'question_id' => $answer['question_id'],
                ],
                [
                    'answer_text' => $answer['answer_text'] ?? null,
                    'score_independent' => $answer['score_independent'],
                    'url_link' => $answer['url_link'] ?? null,
                    'status_user' => 'submitted',
                    'is_draft' => 'false',
                    'pengajuan_user_id' => $pengajuan->id,
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Penilaian Mandiri Berhasil Disimpan',
            'data' => $data
        ], 200);
    }
}
