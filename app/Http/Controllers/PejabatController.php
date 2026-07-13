<?php

namespace App\Http\Controllers;

use App\Models\Pejabat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PejabatController extends Controller
{
    public function index()
    {
        $pejabat = Pejabat::all();

        return view('backend.v_pejabat.index', compact('pejabat'));
    }

    public function create()
    {
        if (Auth::user()->role != 0) {
            abort(403);
        }

        return view('backend.v_pejabat.create');
    }
    public function store(Request $request)
    {
        if (Auth::user()->role != 0) {
            abort(403);
        }

        $request->validate([
            'nama_jabatan' => 'required',
            'bidang' => 'required',
        ]);

        Pejabat::create([
            'nama_jabatan' => $request->nama_jabatan,
            'bidang' => $request->bidang,
        ]);

        return redirect()
            ->route('pejabat.index')
            ->with('success', 'Data pejabat berhasil ditambahkan');
    }
    public function edit($id)
    {
        if (Auth::user()->role != 0) {
            abort(403);
        }

        $pejabat = Pejabat::findOrFail($id);

        return view(
            'backend.v_pejabat.edit',
            compact('pejabat')
        );
    }
    public function update(Request $request, $id)
    {
        if (Auth::user()->role != 0) {
            abort(403);
        }

        $request->validate([
            'nama_jabatan' => 'required',
            'bidang' => 'required',
        ]);

        $pejabat = Pejabat::findOrFail($id);

        $pejabat->update([
            'nama_jabatan' => $request->nama_jabatan,
            'bidang' => $request->bidang,
        ]);

        return redirect()
            ->route('pejabat.index')
            ->with('success', 'Data pejabat berhasil diperbarui');
    }
    public function destroy($id)
    {
        if (Auth::user()->role != 0) {
            abort(403);
        }

        $pejabat = Pejabat::findOrFail($id);

        $pejabat->delete();

        return redirect()
            ->route('pejabat.index')
            ->with('success', 'Data pejabat berhasil dihapus');
    }
}
