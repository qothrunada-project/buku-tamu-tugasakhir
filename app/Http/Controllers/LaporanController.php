<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tamu;
use App\Models\Pejabat;
use App\Models\TujuanKunjungan;

class LaporanController extends Controller
{
    public function index()
    {
        $pejabat = Pejabat::all();
        $tujuan = TujuanKunjungan::all();

        return view('backend.v_laporan.index', compact('pejabat', 'tujuan'));
    }

    public function cetak(Request $request)
    {
        //VALIDASI SEDERHANA
        $request->validate([
            'tanggal_awal' => 'required|date|before_or_equal:today',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
        ]);

        //QUERY DASAR
        $query = Tamu::query();

        //FILTER TANGGAL (WAJIB)
        $query->whereBetween('tanggal_kunjungan', [
            $request->tanggal_awal,
            $request->tanggal_akhir
        ]);

        //FILTER PEJABAT (OPSIONAL)
        if ($request->id_pejabat) {
            $query->where('id_pejabat', $request->id_pejabat);
        }

        //FILTER TUJUAN (OPSIONAL)
        if ($request->id_tujuan) {
            $query->where('id_tujuan', $request->id_tujuan);
        }

        //FILTER INSTANSI (OPSIONAL)
        if ($request->instansi) {
            $query->where('instansi', 'like', '%' . $request->instansi . '%');
        }

        //AMBIL DATA
        $tamu = $query->with(['pejabat', 'tujuan'])->get();

        return view('backend.v_laporan.cetak', compact('tamu', 'request'));
    }
}
