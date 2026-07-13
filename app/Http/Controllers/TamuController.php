<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use App\Models\Pejabat;
use App\Models\TujuanKunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TamuController extends Controller
{
    // Tampilkan data tamu
    public function index(Request $request)
    {
        $search = $request->get('search');

        $query = Tamu::query();

        if ($search) {
            $query->where('nama', 'like', "%{$search}%")
                ->orWhere('telepon', 'like', "%{$search}%")
                ->orWhere('instansi', 'like', "%{$search}%")
                ->orWhere('tanggal_kunjungan', 'like', "%{$search}%")
                ->orWhere('keperluan', 'like', "%{$search}%")
                ->orWhere('feedback', 'like', "%{$search}%")
                ->orWhere('saran', 'like', "%{$search}%");
        }

        $tamu = $query->orderBy('id', 'desc')->get();

        return view('backend.v_tamu.index', [
            'tamu' => $tamu,
        ]);
    }

    // Form tambah tamu backend
    public function create()
    {
        $pejabat = \App\Models\Pejabat::all();
        $tujuan = \App\Models\TujuanKunjungan::all();

        return view('backend.v_tamu.create', compact('pejabat', 'tujuan'));
    }

    // Simpan data tamu dari backend
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'instansi' => 'required|string|max:255',
            'tanggal_kunjungan' => 'required|date',
            'keperluan' => 'required|string',
            'feedback' => 'nullable|string',
            'saran' => 'nullable|string',
            'id_pejabat' => 'required',
            'id_tujuan' => 'required',
        ]);

        $tamu = Tamu::create([
            'nama' => $request->nama,
            'telepon' => $request->telepon,
            'instansi' => $request->instansi,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'keperluan' => $request->keperluan,
            'feedback' => $request->feedback,
            'saran' => $request->saran,
            'id_pejabat' => $request->id_pejabat,
            'id_tujuan' => $request->id_tujuan,
        ]);

        // simpan ID untuk bukti kunjungan
        session([
            'success' => true,
            'just_submitted' => true,
            'id_tamu' => $tamu->id
        ]);

        return redirect()
            ->route('tamu.index')
            ->with('success', 'Tamu berhasil ditambahkan!');
    }

    // Edit data tamu
    public function edit($id)
    {
        $tamu = Tamu::findOrFail($id);
        return view('backend.v_tamu.edit', compact('tamu'));
    }

    // Update data tamu
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'instansi' => 'required|string|max:255',
            'tanggal_kunjungan' => 'required|date',
            'keperluan' => 'required|string',
            'feedback' => 'nullable|string',
            'saran' => 'nullable|string',
        ]);

        $tamu = Tamu::findOrFail($id);

        $tamu->update([
            'nama' => $request->nama,
            'telepon' => $request->telepon,
            'instansi' => $request->instansi,
            'tanggal_kunjungan' => $request->tanggal_kunjungan,
            'keperluan' => $request->keperluan,
            'feedback' => $request->feedback,
            'saran' => $request->saran,
        ]);

        return redirect()->route('tamu.index')->with('success', 'Data tamu berhasil diperbarui!');
    }

    // Hapus data tamu
    public function destroy($id)
    {
        if (Auth::user()->role != 0) {
            abort(403);
        }
        $tamu = Tamu::findOrFail($id);
        $tamu->delete();
        return redirect()
            ->route('tamu.index')
            ->with('success', 'Tamu berhasil dihapus!');
    }

    public function storeFeedback(Request $request)
    {
        $request->validate([
            'tamu_id' => 'required|exists:tamu,id',
            'feedback' => 'required|string',
            'saran' => 'nullable|string',
        ]);

        $tamu = Tamu::find($request->tamu_id);

        if (!$tamu) {
            return response()->json([
                'success' => false,
                'message' => 'Data tamu tidak ditemukan.'
            ], 404);
        }

        $tamu->update([
            'feedback' => $request->feedback,
            'saran' => $request->saran,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih atas feedback Anda!'
        ]);
    }
    // public function bukti($id)
    // {
    //     $tamu = Tamu::findOrFail($id);

    //     return view('frontend.bukti', compact('tamu'));
    // }
}
