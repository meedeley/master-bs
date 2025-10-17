<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Opd;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PengajuanController extends Controller
{
    /**
     * Display a listing of the resource.
     * Only show single pengajuan per user
     */
    public function index()
    {
        $user = Auth::user();

        $query = Pengajuan::with('user')->latest();

        if ($user->role === 'user') {
            $query->where('user_id', $user->id);
        }

        $data = $query->first();

        return view('pengajuan.index', compact('data'));
    }


    /**
     * Store a newly created resource in storage.
     * Check if user already has pengajuan before creating
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|min:5|max:255',
            'description' => 'required|string',
        ], [
            'judul.required' => 'Judul tidak boleh kosong',
            'judul.min' => 'Judul minimal 5 karakter',
            'judul.max' => 'Judul maksimal 255 karakter',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        Pengajuan::create([
            'judul' => trim($request->judul),
            'description' => $request->description,
            'user_id' => $user->id,
            'is_valid' => 0,
        ]);

        return redirect()->back()->with('success', "Sukses Menambah Data Pengajuan");
    }

    /**
     * Update the specified resource in storage.
     * Only allow owner to update
     */
    public function update(Request $request, $id)
    {
        
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|min:5|max:255',
            'description' => 'required|string'
        ], [
            'judul.required' => 'Judul tidak boleh kosong',
            'judul.min' => 'Judul minimal 5 karakter',
            'judul.max' => 'Judul maksimal 255 karakter',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

            $pengajuan = Pengajuan::findOrFail($id);

            if ($pengajuan->user_id !== $user->id && $user->role !== 'admin') {
                return redirect()->route('pengajuan.index')
                    ->with('error', 'Anda tidak memiliki izin untuk mengubah pengajuan ini.');
            }

            $pengajuan->update([
                'judul' => trim($request->judul),
                'description' => $request->description
            ]);

            return redirect()->back()->with('success', "Sukses melakukan update data pengajuan penilaian");
    }

    

    /**
     * Remove the specified resource from storage.
     * Only allow owner or admin to delete
     */
    public function destroy($id)
    {
        $user = Auth::user();

        try {
            $pengajuan = Pengajuan::findOrFail($id);

            // Check if current user is the owner or admin
            if ($pengajuan->user_id !== $user->id && $user->role !== 'admin') {
                return redirect()->route('pengajuan.index')
                    ->with('error', 'Anda tidak memiliki izin untuk menghapus pengajuan ini.');
            }

            // Store info for logging
            $pengajuanJudul = $pengajuan->judul;
            $pengajuanId = $pengajuan->id;

            // Delete the pengajuan
            $pengajuan->delete();

            return redirect()->route('pengajuan.index')
                ->with('success', "Pengajuan '{$pengajuanJudul}' berhasil dihapus. Anda sekarang bisa membuat pengajuan baru.");
        } catch (\Exception $e) {
            return redirect()->route('pengajuan.index')
                ->with('error', 'Pengajuan gagal dihapus. Silakan coba lagi.');
        }
    }
}
