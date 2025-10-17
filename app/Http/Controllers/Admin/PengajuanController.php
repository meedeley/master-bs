<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PengajuanController extends Controller
{

    public function index()
    {

        $data = Pengajuan::query()->get();
        return view('pengajuanadmin.index', compact('data'));
    }

    public function validate(Request $request)
    {
        try {
            $user = Auth::user();

            if ($user->role != ("Admin" && "Super Admin")) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki izin untuk validasi pengajuan',
                ], 403);
            }

            // Validate input
            $validator = Validator::make($request->all(), [
                'id' => 'required|exists:pengajuans,id',
                'is_valid' => 'required|boolean',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi data gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $pengajuan = Pengajuan::findOrFail($request->id);

            // Check if pengajuan status already valid
            if ($pengajuan->is_valid == 1 && $request->is_valid) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengajuan sudah divalidasi sebelumnya',
                ], 422);
            }

            // Update validation status
            $pengajuan->update([
                'is_valid' => $request->is_valid ? 1 : 0,
            ]);

            $message = $request->is_valid
                ? "Pengajuan dari {$pengajuan->user->username} berhasil divalidasi."
                : "Validasi pengajuan dari {$pengajuan->user->username} dibatalkan.";

            return response()->json([
                'success' => true,
                'message' => $message,
                'pengajuan_id' => $pengajuan->id,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server',
            ], 500);
        }
    }
}
