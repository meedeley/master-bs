<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Questions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\Console\Question\Question;

class PertanyaanController extends Controller
{

    public function index()
    {
        $klaster = request('klaster');
        $search = request('search');

        $fetchCluster = Questions::query()->distinct()->pluck('cluster');

        $questions = Questions::query()
            ->when($klaster, function (Builder $query, $klaster) {
                $query->where('cluster', $klaster);
            })
            ->when($search, function (Builder $query, $search) {
                $query->where('question_text', 'LIKE', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view("questions.index", compact('questions', 'fetchCluster', 'klaster', 'search'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'question_text' => 'required|string',
            'cluster' => 'required'
        ]);

        Questions::query()->create([
            'question_text' => $request->question_text,
            'cluster' => $request->cluster
        ]);

        return redirect()->back()->with('success', 'Sukses membuat daftar pertanyaan baru');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "question_text" => "required|string",
            "cluster" => "required|numeric"
        ]);


        $questions = Questions::query()->findOrFail($id);

        $questions->update([
            'question_text' => $request->question_text,
            "cluster" => $request->cluster
        ]);

        return redirect()->back()->with("success", "sukses mengupdate data pertanyaan");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Questions $pertanyaan)
    {

        $pertanyaan->delete();

        return redirect()->back()->with('success', "Sukses menghapus data pertanyaan");
    }
}
