@extends('backend.v_layouts.app')

@section('content')
    <div class="section-header">
        <h1>Tambah Pejabat</h1>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-body">

                <form action="{{ route('pejabat.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Nama Jabatan</label>
                        <input type="text" name="nama_jabatan" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Bidang</label>
                        <input type="text" name="bidang" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="{{ route('pejabat.index') }}" class="btn btn-secondary">
                        Batal
                    </a>

                </form>

            </div>
        </div>
    </div>
@endsection
