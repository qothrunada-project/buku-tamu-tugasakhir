@extends('backend.v_layouts.app')

@section('content')
    <div class="section-header">
        <h1>Laporan</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active">
                <a href="{{ route('backend.beranda') }}">Dashboard</a>
            </div>
            <div class="breadcrumb-item">Laporan</div>
        </div>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-body">

                <form action="{{ route('laporan.cetak') }}" method="GET" target="_blank">

                    {{-- ================= HEADER ================= --}}
                    <div class="row mb-3">

                        {{-- KIRI --}}
                        <div class="col-md-6">
                            <label class="font-weight-bold">
                                Cetak Laporan
                            </label>
                            <div style="font-size:12px; color:#666;">
                                Pilih filter berdasarkan tanggal, pejabat, tujuan, atau instansi
                            </div>
                        </div>

                        {{-- KANAN (QUICK FILTER) --}}
                        <div class="col-md-6 text-right">

                            <label style="font-weight:600; display:block;">
                                Cetak Lengkap Otomatis
                            </label>

                            <small style="color:#666; display:block; margin-bottom:5px;">
                                Cetak cepat tanpa isi form manual
                            </small>

                            <div class="btn-group">

                                <a href="{{ route('laporan.cetak', [
                                    'tanggal_awal' => now()->toDateString(),
                                    'tanggal_akhir' => now()->toDateString(),
                                ]) }}"
                                    class="btn btn-outline-success btn-sm" target="_blank">
                                    Hari Ini
                                </a>

                                <a href="{{ route('laporan.cetak', [
                                    'tanggal_awal' => now()->startOfWeek()->toDateString(),
                                    'tanggal_akhir' => now()->endOfWeek()->toDateString(),
                                ]) }}"
                                    class="btn btn-outline-primary btn-sm" target="_blank">
                                    Minggu Ini
                                </a>

                                <a href="{{ route('laporan.cetak', [
                                    'tanggal_awal' => now()->startOfMonth()->toDateString(),
                                    'tanggal_akhir' => now()->endOfMonth()->toDateString(),
                                ]) }}"
                                    class="btn btn-outline-info btn-sm" target="_blank">
                                    Bulan Ini
                                </a>

                            </div>

                        </div>

                    </div>

                    <hr>

                    {{-- ================= FILTER MANUAL ================= --}}
                    <div class="row">

                        {{-- KIRI: TANGGAL --}}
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

                        {{-- KANAN: FILTER TAMBAHAN --}}
                        <div class="col-md-6">

                            <div class="form-group">
                                <label>Pejabat</label>
                                <select name="id_pejabat" class="form-control">
                                    <option value="">-- Semua Pejabat --</option>
                                    @foreach ($pejabat as $p)
                                        <option value="{{ $p->id_pejabat }}">
                                            {{ $p->nama_jabatan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Tujuan</label>
                                <select name="id_tujuan" class="form-control">
                                    <option value="">-- Semua Tujuan --</option>
                                    @foreach ($tujuan as $t)
                                        <option value="{{ $t->id_tujuan }}">
                                            {{ $t->nama_tujuan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Instansi</label>
                                <input type="text" name="instansi" class="form-control"
                                    placeholder="Contoh: Sekolah / Dinas / Perusahaan">
                            </div>

                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-print"></i> Cetak Laporan
                    </button>

                </form>

            </div>
        </div>
    </div>
@endsection
