@extends('backend.v_layouts.app')

@section('content')
    <div class="section-header">
        <h1>Tambah Tamu</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('backend.beranda') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('tamu.index') }}">Data Tamu</a></div>
            <div class="breadcrumb-item">Tambah Tamu</div>
        </div>
    </div>
    <div class="section-body">
        <div class="card">
            <div class="card-body">
                <h5>Form Tambah Tamu</h5>
                <form action="{{ route('tamu.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" value="{{ old('nama') }}"
                            class="form-control @error('nama') is-invalid @enderror" required>
                        <div class="invalid-feedback">Silakan isi nama anda</div>
                    </div>

                    <div class="form-group">
                        <label>Telepon</label>
                        <input type="text" name="telepon" value="{{ old('telepon') }}"
                            class="form-control @error('telepon') is-invalid @enderror">
                        <div class="invalid-feedback">Silakan isi telepon anda</div>
                    </div>

                    <div class="form-group">
                        <label>Instansi</label>
                        <input type="text" name="instansi" value="{{ old('instansi') }}"
                            class="form-control @error('instansi') is-invalid @enderror">
                        <div class="invalid-feedback">Silakan isi instansi anda</div>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Kunjungan</label>
                        <input type="date" name="tanggal_kunjungan"
                            value="{{ old('tanggal_kunjungan', now()->format('Y-m-d')) }}"
                            class="form-control @error('tanggal_kunjungan') is-invalid @enderror" max="{{ date('Y-m-d') }}">
                        <div class="invalid-feedback">Silakan isi tanggal kunjungan anda</div>
                    </div>
                    <div class="form-group">
                        <label>Pejabat Yang Dituju</label>
                        <select name="id_pejabat" class="form-control" required>
                            <option value="">-- Pilih Pejabat --</option>

                            @foreach ($pejabat as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->nama_jabatan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tujuan Kunjungan</label>
                        <select name="id_tujuan" class="form-control" required>
                            <option value="">-- Pilih Tujuan --</option>

                            @foreach ($tujuan as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->nama_tujuan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Keperluan</label>
                        <textarea name="keperluan" class="form-control @error('keperluan') is-invalid @enderror" required>{{ old('keperluan') }}</textarea>
                        <div class="invalid-feedback">Silakan isi keperluan anda</div>
                    </div>

                    @if (Auth::user()->role == 0)
                        <div class="form-group">
                            <label>Feedback</label>
                            <div class="d-flex justify-content-around flex-wrap mt-2">
                                <label class="feedback-label">
                                    <input type="radio" name="feedback" value="sangat_tidak_puas"
                                        {{ old('feedback') == 'sangat_tidak_puas' ? 'checked' : '' }} hidden>
                                    <span>😡</span>
                                </label>
                                <label class="feedback-label">
                                    <input type="radio" name="feedback" value="tidak_puas"
                                        {{ old('feedback') == 'tidak_puas' ? 'checked' : '' }} hidden>
                                    <span>🙁</span>
                                </label>
                                <label class="feedback-label">
                                    <input type="radio" name="feedback" value="biasa"
                                        {{ old('feedback') == 'biasa' ? 'checked' : '' }} hidden>
                                    <span>😐</span>
                                </label>
                                <label class="feedback-label">
                                    <input type="radio" name="feedback" value="puas"
                                        {{ old('feedback') == 'puas' ? 'checked' : '' }} hidden>
                                    <span>🙂</span>
                                </label>
                                <label class="feedback-label">
                                    <input type="radio" name="feedback" value="sangat_puas"
                                        {{ old('feedback') == 'sangat_puas' ? 'checked' : '' }} hidden>
                                    <span>😍</span>
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Saran</label>
                            <textarea name="saran" class="form-control @error('saran') is-invalid @enderror">{{ old('saran') }}</textarea>
                            <div class="invalid-feedback">Silakan isi saran anda</div>
                        </div>
                    @endif
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                    <a href="{{ route('tamu.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection
