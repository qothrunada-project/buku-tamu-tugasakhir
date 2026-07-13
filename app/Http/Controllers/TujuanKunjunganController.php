<?php

namespace App\Http\Controllers;

use App\Models\TujuanKunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TujuanKunjunganController extends Controller
{
    public function index()
    {
        $tujuan = TujuanKunjungan::all();

        return view('backend.v_tujuan.index', compact('tujuan'));
    }
    public function create()
    {
        if (Auth::user()->role != 0) {
            abort(403);
        }

        return view('backend.v_tujuan.create');
    }
    public function store(Request $request)
    {
        if (Auth::user()->role != 0) {
            abort(403);
        }

        $request->validate([
            'nama_tujuan' => 'required|string|max:255',
        ]);

        TujuanKunjungan::create([
            'nama_tujuan' => $request->nama_tujuan,
        ]);

        return redirect()
            ->route('tujuan.index')
            ->with('success', 'Tujuan berhasil ditambahkan');
    }
    public function edit($id)
    {
        if (Auth::user()->role != 0) {
            abort(403);
        }
        $tujuan = TujuanKunjungan::findOrFail($id);

        return view('backend.v_tujuan.edit', compact('tujuan'));
    }
    public function update(Request $request, $id)
    {
        if (Auth::user()->role != 0) {
            abort(403);
        }
        $request->validate([
            'nama_tujuan' => 'required|string|max:255',
        ]);

        $tujuan = TujuanKunjungan::findOrFail($id);

        $tujuan->update([
            'nama_tujuan' => $request->nama_tujuan,
        ]);

        return redirect()
            ->route('tujuan.index')
            ->with('success', 'Tujuan berhasil diperbarui');
    }
    public function destroy($id)
    {
        if (Auth::user()->role != 0) {
            abort(403);
        }
        $tujuan = TujuanKunjungan::findOrFail($id);
        $tujuan->delete();

        return redirect()
            ->route('tujuan.index')
            ->with('success', 'Tujuan berhasil dihapus');
    }
}
