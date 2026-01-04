<?php

namespace App\Http\Controllers;

use App\Models\Kas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KasController extends Controller
{

    public function index(Request $request)
    {
        $query = Kas::query();

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Filter berdasarkan bulan
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        // Filter berdasarkan tahun
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $request->tahun);
        }

        $kas = $query->orderBy('tanggal', 'desc')->get();

        return view('kas.index', compact('kas'));
    }

    // untuk menampilkan tambah kas
    public function create()
    {
        return view('kas.create');
    }

    // menyimpan data kas baru
    public function store(Request $request)
    {
        $request->validate([
            'tanggal'     => 'required',
            'jenis'       => 'required',
            'jumlah'      => 'required|numeric',
            'keterangan'  => 'required',
        ]);

        Kas::create([
            'tanggal'    => $request->tanggal,
            'jenis'      => $request->jenis,
            'jumlah'     => $request->jumlah,
            'keterangan' => $request->keterangan,
            'user_id'    => Auth::id(),
        ]);

        return redirect()->route('kas.index')
            ->with('success', 'Data kas berhasil ditambahkan');
    }

    // untuk menampilkan edit kas
    public function edit($id)
    {
        $kas = Kas::findOrFail($id);

        return view('kas.edit', compact('kas'));
    }

    // menyimpan perubahan data kas
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal'     => 'required',
            'jenis'       => 'required',
            'jumlah'      => 'required|numeric',
            'keterangan'  => 'required',
        ]);

        $kas = Kas::findOrFail($id);

        $kas->update([
            'tanggal'    => $request->tanggal,
            'jenis'      => $request->jenis,
            'jumlah'     => $request->jumlah,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('kas.index')
            ->with('success', 'Data kas berhasil diperbarui');
    }

    // hapus data kas
    public function destroy($id)
    {
        Kas::findOrFail($id)->delete();

        return back()->with('success', 'Data kas berhasil dihapus');
    }
}
