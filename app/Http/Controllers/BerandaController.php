<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tamu;
use Carbon\Carbon;

class BerandaController extends Controller
{
    public function berandaBackend(Request $request)
    {
        $filter = $request->get('filter', 'bulan'); // default bulanan

        // === Kartu Statistik ===
        $totalTamuHariIni = Tamu::whereDate('tanggal_kunjungan', Carbon::today())->count();
        $totalTamuMingguIni = Tamu::whereBetween('tanggal_kunjungan', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->count();
        $totalTamuBulanIni = Tamu::whereMonth('tanggal_kunjungan', Carbon::now()->month)
            ->whereYear('tanggal_kunjungan', Carbon::now()->year)
            ->count();
        $totalTamuTahunIni = Tamu::whereYear('tanggal_kunjungan', Carbon::now()->year)->count();

        // === Chart Statistik ===
        $labels = [];
        $data = [];

        if ($filter == 'hari') {
            // 7 hari terakhir
            for ($i = 6; $i >= 0; $i--) {
                $tanggal = Carbon::today()->subDays($i);
                $labels[] = $tanggal->format('d M');
                $data[] = Tamu::whereDate('tanggal_kunjungan', $tanggal)->count();
            }
        } elseif ($filter == 'minggu') {
            // 4 minggu terakhir
            for ($i = 3; $i >= 0; $i--) {
                $start = Carbon::now()->subWeeks($i)->startOfWeek();
                $end   = Carbon::now()->subWeeks($i)->endOfWeek();
                $labels[] = "Minggu " . $start->format('d M');
                $data[] = Tamu::whereBetween('tanggal_kunjungan', [$start, $end])->count();
            }
        } elseif ($filter == 'bulan') {
            // 12 bulan (tahun ini)
            for ($i = 1; $i <= 12; $i++) {
                $labels[] = Carbon::create()->month($i)->translatedFormat('F');
                $data[] = Tamu::whereMonth('tanggal_kunjungan', $i)
                    ->whereYear('tanggal_kunjungan', Carbon::now()->year)
                    ->count();
            }
        } else {
            // 5 tahun terakhir
            for ($i = 4; $i >= 0; $i--) {
                $tahun = Carbon::now()->subYears($i)->year;
                $labels[] = $tahun;
                $data[] = Tamu::whereYear('tanggal_kunjungan', $tahun)->count();
            }
        }

        return view('backend.v_beranda.index', [
            'totalTamuHariIni'   => $totalTamuHariIni,
            'totalTamuMingguIni' => $totalTamuMingguIni,
            'totalTamuBulanIni'  => $totalTamuBulanIni,
            'totalTamuTahunIni'  => $totalTamuTahunIni,
            'labels'             => $labels,
            'data'               => $data,
            'filter'             => $filter,
        ]);
    }
}
