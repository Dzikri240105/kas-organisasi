<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // LIST ANGGOTA
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $anggota = User::where('role', 'anggota')->get();

        return view('anggota.index', compact('anggota'));
    }

    // FORM EDIT
    public function edit($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $anggota = User::where('role', 'anggota')->findOrFail($id);

        return view('anggota.edit', compact('anggota'));
    }

    // UPDATE + RESET PASSWORD
    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $anggota = User::where('role', 'anggota')->findOrFail($id);

        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email',
            'password' => 'nullable|min:6'
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $anggota->update($data);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui');
    }

    // HAPUS ANGGOTA
    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $anggota = User::where('role', 'anggota')->findOrFail($id);

        // pengaman: admin tidak bisa hapus dirinya sendiri
        if ($anggota->id == Auth::id()) {
            return back()->with('error', 'Tidak bisa menghapus diri sendiri');
        }

        $anggota->delete();

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil dihapus');
    }
}
