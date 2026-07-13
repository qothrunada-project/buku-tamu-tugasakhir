@extends('backend.v_layouts.app')

@section('content')
    <div class="section-header">
        <h1>Edit Tujuan Kunjungan</h1>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-body">

                <form action="{{ route('tujuan.update', $tujuan->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Nama Tujuan</label>
                        <input type="text" name="nama_tujuan" class="form-control" value="{{ $tujuan->nama_tujuan }}"
                            required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('tujuan.index') }}" class="btn btn-secondary">
                        Batal
                    </a>

                </form>

            </div>
        </div>
    </div>
@endsection
