<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Models\Answers;
use App\Models\Pengajuan;
use App\Models\Period;
use App\Models\Questions;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PenilaianController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->get('search');

        $pengajuans = Pengajuan::with(['answer', 'questions', 'user'])
            ->where('is_valid', 1)
            ->when($search, function ($query, $search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('username', 'like', "%{$search}%");
                });
            })
            ->paginate(10)
            ->appends(['search' => $search]);


        return view('assessments.index', [
            'pengajuans' => $pengajuans,
            'search' => $search,
        ]);
    }


    public function show(Request $request, int $id)
    {
        $answers = Answers::with(['user', 'question'])
            ->when($request->has('user_filter') && $request->user_filter != 'all', function ($query) use ($request) {
                return $query->where('user_id', $request->user_filter);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends($request->except('page'));

        if (Auth::user()->role === 'Super Admin') {
            $users = User::whereNotNull('opd_id')->get();
        } else {
            $users = User::where('role', 'User')->get();
        }
        $questions = Questions::all();

        return view('assessments.detail', compact('answers', 'users', 'questions'));
    }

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


        Answers::create([
            'user_id' => $request->user_id,
            'question_id' => $request->question_id,
            'answer_text' => $request->answer_text,
        ]);

        return redirect()->route('supervisor.penilaian')->with('success', 'Answer berhasil ditambahkan!');
    }

    public function updateScore(Request $request, $id)
    {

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
            'score_assement' => 'nullable|numeric|min:0|max:100',
        ]);


        $answer = Answers::findOrFail($id);
        $answer->score_assement = $request->score;
        $answer->graded_by = Auth::user()->id;
        $answer->save();

        return response()->json([
            'success' => true,
            'message' => 'Score updated successfully',
            'score'   => $answer->score,
            'graded_by' => $answer->graded_by
        ]);
    }

    public function updateStatus(Request $request, $user_id)
    {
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
            'status_sp' => 'required|in:accepted,rejected',
            'note_supervisor' => 'nullable|string|max:1000',
        ]);

        Answers::where('user_id', $user_id)
            ->update([
                'status_sp' => $request->status_sp,
                'note_supervisor' => $request->supervisor_note,
                'graded_by' => Auth::user()->id
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diubah menjadi ' . $request->status_sp . ' untuk semua jawaban user'
        ]);
    }

    public function destroy($id)
    {
        $assessment = Answers::findOrFail($id);
        $assessment->delete();

        return redirect()->route('supervisor.penilaian')->with('success', 'Answer berhasil dihapus!');
    }
}
