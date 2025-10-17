<?php

namespace App\Http\Controllers;

use App\Models\Questions;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class QuestionController extends Controller
{
    // 📋 Tampilkan pertanyaan berdasarkan pengajuan
    public function getQuestionsByPengajuan($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);
        $questions = $pengajuan->questions()->paginate(10);

        return view('questions.index', compact('pengajuan', 'questions'));
    }

    // ➕ Simpan pertanyaan baru dan buat relasi
    public function storeByPengajuan(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'question_text' => 'required|string',
            'cluster' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $question = Questions::create([
                'question_text' => $request->question_text,
                'cluster' => $request->cluster,
            ]);

            DB::table('pengajuan_questions')->insert([
                'pengajuan_id' => $id,
                'question_id' => $question->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('getQuestionsBypengajuan', $id)
                ->with('success', 'Pertanyaan berhasil ditambahkan dan dikaitkan dengan pengajuan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('getQuestionsBypengajuan', $id)
                ->with('error', 'Gagal menambahkan pertanyaan: ' . $e->getMessage());
        }
    }

    // ✏️ Update pertanyaan (yang terkait dengan pengajuan tertentu)
    public function updateByPengajuan(Request $request, $pengajuan_id, $question_id)
    {
        $validator = Validator::make($request->all(), [
            'question_text' => 'required|string',
            'cluster' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $question = Questions::findOrFail($question_id);
            $question->update([
                'question_text' => $request->question_text,
                'cluster' => $request->cluster,
            ]);

            return redirect()->route('getQuestionsBypengajuan', $pengajuan_id)
                ->with('success', 'Pertanyaan berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('getQuestionsBypengajuan', $pengajuan_id)
                ->with('error', 'Gagal memperbarui pertanyaan: ' . $e->getMessage());
        }
    }

    // 🗑️ Hapus pertanyaan dan relasi pivot-nya
    public function destroyByPengajuan($pengajuan_id, $question_id)
    {
        try {
            DB::table('pengajuan_questions')
                ->where('pengajuan_id', $pengajuan_id)
                ->where('question_id', $question_id)
                ->delete();

            Questions::findOrFail($question_id)->delete();

            return redirect()->route('getQuestionsBypengajuan', $pengajuan_id)
                ->with('success', 'Pertanyaan berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('getQuestionsBypengajuan', $pengajuan_id)
                ->with('error', 'Gagal menghapus pertanyaan: ' . $e->getMessage());
        }
    }
}
