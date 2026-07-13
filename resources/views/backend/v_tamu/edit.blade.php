@extends('backend.v_layouts.app')

@section('content')
    <div class="section-header">
        <h1>Edit Tamu</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('backend.beranda') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('tamu.index') }}">Data Tamu</a></div>
            <div class="breadcrumb-item">Edit Tamu</div>
        </div>
    </div>
    <div class="section-body">
        <div class="card">
            <div class="card-body">
                <h5>Form Edit Tamu</h5>
                <form action="{{ route('tamu.update', $tamu->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" value="{{ old('nama', $tamu->nama) }}"
                            class="form-control @error('nama') is-invalid @enderror" required>
                        <div class="invalid-feedback">Silakan isi nama anda</div>
                    </div>

                    <div class="form-group">
                        <label>Telepon</label>
                        <input type="text" name="telepon" value="{{ old('telepon', $tamu->telepon) }}"
                            class="form-control @error('telepon') is-invalid @enderror">
                        <div class="invalid-feedback">Silakan isi telepon anda</div>
                    </div>

                    <div class="form-group">
                        <label>Instansi</label>
                        <input type="text" name="instansi" value="{{ old('instansi', $tamu->instansi) }}"
                            class="form-control @error('instansi') is-invalid @enderror">
                        <div class="invalid-feedback">Silakan isi instansi anda</div>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Kunjungan</label>
                        <input type="date" name="tanggal_kunjungan"
                            value="{{ old('tanggal_kunjungan', $tamu->tanggal_kunjungan) }}"
                            class="form-control @error('tanggal_kunjungan') is-invalid @enderror">
                        <div class="invalid-feedback">Silakan isi tanggal kunjungan anda</div>
                    </div>

                    <div class="form-group">
                        <label>Keperluan</label>
                        <textarea name="keperluan" class="form-control @error('keperluan') is-invalid @enderror" required>{{ old('keperluan', $tamu->keperluan) }}</textarea>
                        <div class="invalid-feedback">Silakan isi keperluan anda</div>
                    </div>

                    <div class="form-group">
                        <label>Feedback</label>
                        <div class="d-flex justify-content-around flex-wrap mt-2">
                            <label class="feedback-label">
                                <input type="radio" name="feedback" value="sangat_tidak_puas"
                                    {{ old('feedback', $tamu->feedback) == 'sangat_tidak_puas' ? 'checked' : '' }} hidden>
                                <span>😡</span>
                            </label>
                            <label class="feedback-label">
                                <input type="radio" name="feedback" value="tidak_puas"
                                    {{ old('feedback', $tamu->feedback) == 'tidak_puas' ? 'checked' : '' }} hidden>
                                <span>🙁</span>
                            </label>
                            <label class="feedback-label">
                                <input type="radio" name="feedback" value="biasa"
                                    {{ old('feedback', $tamu->feedback) == 'biasa' ? 'checked' : '' }} hidden>
                                <span>😐</span>
                            </label>
                            <label class="feedback-label">
                                <input type="radio" name="feedback" value="puas"
                                    {{ old('feedback', $tamu->feedback) == 'puas' ? 'checked' : '' }} hidden>
                                <span>🙂</span>
                            </label>
                            <label class="feedback-label">
                                <input type="radio" name="feedback" value="sangat_puas"
                                    {{ old('feedback', $tamu->feedback) == 'sangat_puas' ? 'checked' : '' }} hidden>
                                <span>😍</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Saran</label>
                        <textarea name="saran" class="form-control @error('saran') is-invalid @enderror">{{ old('saran', $tamu->saran) }}</textarea>
                        <div class="invalid-feedback">Silakan isi saran anda</div>
                    </div>

                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
                    <a href="{{ route('tamu.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection
