<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Opd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $users = User::with('opd')->where('role', '!=', 'Super Admin')->paginate(10);
            $opds = Opd::all(); // Untuk dropdown OPD di modal
            return view('users.index', compact('users', 'opds'));
        } catch (\Exception $e) {
            return redirect()->route('users.index')->with('error', 'Gagal mengambil data users.');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|string|in:Super Admin,Admin,Supervisor,User',
            'opd_id' => 'nullable|exists:opds,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            User::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'opd_id' => $request->opd_id,
            ]);

            return redirect()->route('users.index')->with('success', 'User berhasil dibuat!');
        } catch (\Exception $e) {
            return redirect()->route('users.index')->with('error', 'User gagal dibuat.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($id),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|string|in:Super Admin,Admin,Supervisor,User',
            'opd_id' => 'nullable|exists:opds,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $user = User::findOrFail($id);

            $data = [
                'username' => $request->username,
                'email' => $request->email,
                'role' => $request->role,
                'opd_id' => $request->opd_id,
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            return redirect()->route('users.index')->with('success', 'User berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->route('users.index')->with('error', 'User gagal diperbarui.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();

            return redirect()->route('users.index')->with('success', 'User berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('users.index')->with('error', 'User gagal dihapus.');
        }
    }
}
