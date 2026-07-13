<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pejabat;
use App\Models\TujuanKunjungan;
use App\Models\Tamu;

class FormTamuController extends Controller
{
    public function create()
    {
        $pejabat = Pejabat::all();
        $tujuan = TujuanKunjungan::all();

        return view('formtamu', compact('pejabat', 'tujuan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'telepon' => 'nullable|string|max:20',
            'instansi' => 'nullable|string|max:255',
            'id_pejabat' => 'required',
            'id_tujuan' => 'required',
            'keperluan' => 'required|string',
        ]);

        $tamu = Tamu::create([
            'nama' => $request->nama,
            'telepon' => $request->telepon,
            'instansi' => $request->instansi,
            'tanggal_kunjungan' => now()->toDateString(),
            'keperluan' => $request->keperluan,
            'id_pejabat' => $request->id_pejabat,
            'id_tujuan' => $request->id_tujuan,
        ]);

        session(['telepon' => $request->telepon]);

        return redirect()->route('frontend.index')
            ->with('success', 'Terima kasih telah mengisi buku tamu.')
            ->with('just_submitted', true)
            ->with('bukti_tamu_id', $tamu->id);
    }

    public function buktiKunjungan($id)
    {
        $tamu = Tamu::with(['pejabat', 'tujuan'])->findOrFail($id);

        return view('bukti_kunjungan', compact('tamu'));
    }

    public function formFeedback($id)
    {
        $tamu = Tamu::with(['pejabat', 'tujuan'])->findOrFail($id);

        return view('feedback', compact('tamu'));
    }
}
