@extends('backend.v_layouts.app')

@section('content')

<div class="section-header">
    <h1>Laporan Kunjungan Tamu</h1>
</div>

<div class="section-body">

    {{-- CARD UTAMA --}}
    <div class="card">

        {{-- HEADER --}}
        <div class="card-header">
            <h4>Filter & Cetak Laporan</h4>
        </div>

        <div class="card-body">

            {{-- ================= QUICK ACTION (ATAS) ================= --}}
            <div class="row mb-4">

                {{-- INFO --}}
                <div class="col-md-6">
                    <h6 style="margin-bottom:5px;">📊 Cetak Laporan Cepat</h6>
                    <small class="text-muted">
                        Klik untuk cetak otomatis tanpa isi form manual
                    </small>
                </div>

                {{-- QUICK BUTTON --}}
                <div class="col-md-6 text-right">

                    <div class="btn-group">

                        <a href="{{ route('laporan.cetak', [
                            'tanggal_awal' => now()->toDateString(),
                            'tanggal_akhir' => now()->toDateString(),
                        ]) }}"
                            class="btn btn-success btn-sm" target="_blank">
                            Hari Ini
                        </a>

                        <a href="{{ route('laporan.cetak', [
                            'tanggal_awal' => now()->startOfWeek()->toDateString(),
                            'tanggal_akhir' => now()->endOfWeek()->toDateString(),
                        ]) }}"
                            class="btn btn-primary btn-sm" target="_blank">
                            Minggu Ini
                        </a>

                        <a href="{{ route('laporan.cetak', [
                            'tanggal_awal' => now()->startOfMonth()->toDateString(),
                            'tanggal_akhir' => now()->endOfMonth()->toDateString(),
                        ]) }}"
                            class="btn btn-info btn-sm" target="_blank">
                            Bulan Ini
                        </a>

                    </div>

                </div>

            </div>

            <hr>

            {{-- ================= FORM FILTER ================= --}}
            <form action="{{ route('laporan.cetak') }}" method="GET" target="_blank">

                <div class="row">

                    {{-- KIRI --}}
                    <div class="col-md-6">

                        <div class="form-group">
                            <label>Tanggal Awal</label>
                            <input type="date" name="tanggal_awal" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Tanggal Akhir</label>
                            <input type="date" name="tanggal_akhir" class="form-control" required>
                        </div>

                    </div>

                    {{-- KANAN --}}
                    <div class="col-md-6">

                        <div class="form-group">
                            <label>Pejabat yang Dituju</label>
                            <select name="id_pejabat" class="form-control">
                                <option value="">-- Semua --</option>
                                @foreach ($pejabat as $p)
                                <option value="{{ $p->id_pejabat }}">
                                    {{ $p->nama_jabatan }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tujuan Kunjungan</label>
                            <select name="id_tujuan" class="form-control">
                                <option value="">-- Semua --</option>
                                @foreach ($tujuan as $t)
                                <option value="{{ $t->id_tujuan }}">
                                    {{ $t->nama_tujuan }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Instansi Asal</label>
                            <input type="text" name="instansi" class="form-control"
                                placeholder="Contoh: Sekolah / Dinas / Perusahaan">
                        </div>

                    </div>

                </div>

                <button type="submit" class="btn btn-dark">
                    <i class="fas fa-print"></i> Cetak Laporan Lengkap
                </button>

            </form>

        </div>
    </div>

</div>

@endsection