<?php

namespace App\Http\Controllers;

use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PeriodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $periods = Period::when($request->has('status_filter') && $request->status_filter != 'all', function ($query) use ($request) {
                return $query->where('status', $request->status_filter);
            })
                ->orderBy('created_at', 'desc')
                ->paginate(10)
                ->appends($request->except('page'));

            return view('periods.index', compact('periods'));
        } catch (\Exception $e) {
            return redirect()->route('periods.index')->with('error', 'Gagal mengambil data periods.');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            Period::create([
                'name' => $request->name,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'status' => $request->status,
            ]);

            return redirect()->route('periods.index')->with('success', 'Period berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->route('periods.index')->with('error', "Period gagal ditambahkan. $e");
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $period = Period::findOrFail($id);
            $period->update([
                'name' => $request->name,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'status' => $request->status,
            ]);

            return redirect()->route('periods.index')->with('success', 'Period berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->route('periods.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $period = Period::findOrFail($id);
            $period->delete();

            return redirect()->route('periods.index')->with('success', 'Period berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('periods.index')->with('error', 'Period gagal dihapus.');
        }
    }
}
