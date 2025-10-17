<?php

namespace App\Http\Controllers;

use App\Models\Answers;
use App\Models\Period;
use App\Models\Questions;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AssessmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $answers = Answers::with(['user', 'question'])
                ->when($request->has('user_filter') && $request->user_filter != 'all', function ($query) use ($request) {
                    return $query->where('user_id', $request->user_filter);
                })
                ->orderBy('created_at', 'desc')
                ->paginate(10)
                ->appends($request->except('page')); // Menambahkan ini

            if (Auth::user()->role === 'Super Admin') {
                $users = User::whereNotNull('opd_id')->get(); // Super Admin bisa melihat semua user
            } else {
                $users = User::where('role', 'User')->get(); // Selainnya hanya user dengan role User
            }
            $questions = Questions::all();

            return view('assessments.index', compact('answers', 'users', 'questions'));
        } catch (\Exception $e) {
            return redirect()->route('assessments.index')->with('error', 'Gagal mengambil data answers.');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'question_id' => 'required|exists:questions,id',
            'answer_text' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            Answers::create([
                'user_id' => $request->user_id,
                'question_id' => $request->question_id,
                'answer_text' => $request->answer_text,
            ]);

            return redirect()->route('assessments.index')->with('success', 'Answer berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->route('assessments.index')->with('error', 'Answer gagal ditambahkan.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'question_id' => 'required|exists:questions,id',
            'answer_text' => 'required|string',
            'score' => 'nullable|integer',
            'graded_by' => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $assessment = Answers::findOrFail($id);
            $assessment->update([
                'user_id' => $request->user_id,
                'question_id' => $request->question_id,
                'answer_text' => $request->answer_text,
                'score' => $request->score,
                'graded_by' => $request->graded_by,
            ]);

            return redirect()->route('assessments.index')->with('success', 'Answer berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->route('assessments.index')->with('error', 'Answer gagal diperbarui.');
        }
    }

    public function updateScore(Request $request, $id)
    {
        try {
            // Cek apakah ada periode aktif
            $today = Carbon::today();
            $period = Period::where('start_date', '<=', $today)
                ->where('end_date', '>=', $today)
                ->where('status', 'active')
                ->first();

            if (!$period) {
                return response()->json([
                    'success' => false,
                    'message' => 'Penilaian tidak dapat dilakukan di luar masa period',
                ], 403);
            }

            $request->validate([
                'score' => 'nullable|numeric|min:0|max:100',
            ]);

            $answer = Answers::findOrFail($id);
            $answer->score = $request->score;
            $answer->graded_by = Auth::user()->id;
            $answer->save();

            return response()->json([
                'success' => true,
                'message' => 'Score updated successfully',
                'score'   => $answer->score,
                'graded_by' => $answer->graded_by
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update score',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Request $request, $user_id)
    {
        try {
            // Cek periode aktif
            $today = Carbon::today();
            $period = Period::where('start_date', '<=', $today)
                ->where('end_date', '>=', $today)
                ->where('status', 'active')
                ->first();

            if (!$period) {
                return response()->json([
                    'success' => false,
                    'message' => 'Perubahan status tidak dapat dilakukan di luar masa period',
                ], 403);
            }

            $request->validate([
                'status_sp' => 'required|in:accepted,rejected'
            ]);

            Answers::where('user_id', $user_id)
                ->update([
                    'status_sp' => $request->status_sp,
                    'graded_by' => Auth::user()->id
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diubah menjadi ' . $request->status_sp . ' untuk semua jawaban user'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $assessment = Answers::findOrFail($id);
            $assessment->delete();

            return redirect()->route('assessments.index')->with('success', 'Answer berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('assessments.index')->with('error', 'Answer gagal dihapus.');
        }
    }
}
