@extends('backend.v_layouts.app')

@section('content')
    <div class="section-header">
        <h1>Tambah Tujuan Kunjungan</h1>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-body">

                <form action="{{ route('tujuan.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Nama Tujuan</label>
                        <input type="text" name="nama_tujuan" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="{{ route('tujuan.index') }}" class="btn btn-secondary">
                        Batal
                    </a>

                </form>

            </div>
        </div>
    </div>
@endsection
