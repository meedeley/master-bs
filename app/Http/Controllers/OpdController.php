<?php

namespace App\Http\Controllers;

use App\Models\Opd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class OpdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $opds = Opd::when($request->has('search') && $request->search != '', function ($query) use ($request) {
                return $query->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('address', 'like', '%' . $request->search . '%');
            })
                ->orderBy('created_at', 'desc')
                ->paginate(10)
                ->appends($request->except('page'));

            return view('opds.index', compact('opds'));
        } catch (\Exception $e) {
            return redirect()->route('opds.index')->with('error', 'Gagal mengambil data OPD.');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            Opd::create([
                'name' => $request->name,
                'address' => $request->address,
            ]);

            return redirect()->route('opds.index')->with('success', 'OPD berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->route('opds.index')->with('error', 'OPD gagal ditambahkan.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $opd = Opd::findOrFail($id);
            $opd->update([
                'name' => $request->name,
                'address' => $request->address,
            ]);

            return redirect()->route('opds.index')->with('success', 'OPD berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->route('opds.index')->with('error', 'OPD gagal diperbarui.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $opd = Opd::findOrFail($id);
            $opd->delete();

            return redirect()->route('opds.index')->with('success', 'OPD berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('opds.index')->with('error', 'OPD gagal dihapus.');
        }
    }
}
