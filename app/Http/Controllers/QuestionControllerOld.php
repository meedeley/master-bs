<?php

namespace App\Http\Controllers;

use App\Models\Questions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $questions = Questions::paginate(10);
            return view('questions.index', compact('questions'));
        } catch (\Exception $e) {
            return redirect()->route('questions.index')->with('error', 'Gagal mengambil data questions.');
        }
    }


    public function getQuestionsBypengajuan($id)
    {

        try {
            $questions = DB::table('pengajuan_questions')
                ->join('pengajuans', 'pengajuan_questions.pengajuan_id', '=', 'pengajuans.id')
                ->join('questions', 'pengajuan_questions.question_id', '=', 'questions.id')
                ->where('pengajuans.id', $id)
                ->select('questions.*')
                ->paginate(10);

            return view('questions.index', compact('questions'));
        } catch (\Exception $e) {
            echo $e->getMessage();
            die();
            return redirect()->route('questions.index')->with('error', "Gagal mengambil data questions.$e->getMessage()");
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'question_text' => 'required|string',
            'cluster' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            Questions::create([
                'question_text' => $request->question_text,
                'cluster' => $request->cluster,
            ]);

            return redirect()->route('questions.index')->with('success', 'Question berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->route('questions.index')->with('error', 'Question gagal ditambahkan.');
        }
    }

    public function storebyPengajuan(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'question_text' => 'required|string',
            'cluster' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Simpan pertanyaan baru
            $question = Questions::create([
                'question_text' => $request->question_text,
                'cluster' => $request->cluster,
            ]);

            // Buat relasi di tabel pivot pengajuan_quest
            \DB::table('pengajuan_quest')->insert([
                'pengajuan_id' => $id,
                'quest_id' => $question->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()
                ->route('getQuestionsBypengajuan', $id)
                ->with('success', 'Pertanyaan berhasil ditambahkan dan dikaitkan dengan pengajuan!');
        } catch (\Exception $e) {
            return redirect()
                ->route('getQuestionsBypengajuan', $id)
                ->with('error', 'Gagal menambahkan pertanyaan: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'question_text' => 'required|string',
            'cluster' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $question = Questions::findOrFail($id);
            $question->update([
                'question_text' => $request->question_text,
                'cluster' => $request->cluster,
            ]);

            return redirect()->route('questions.index')->with('success', 'Question berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->route('questions.index')->with('error', 'Question gagal diperbarui.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $question = Questions::findOrFail($id);
            $question->delete();

            return redirect()->route('questions.index')->with('success', 'Question berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('questions.index')->with('error', 'Question gagal dihapus.');
        }
    }
}
