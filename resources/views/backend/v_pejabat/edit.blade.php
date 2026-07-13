@extends('backend.v_layouts.app')

@section('content')
    <div class="section-header">
        <h1>Edit Pejabat</h1>
    </div>
    <div class="section-body">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('pejabat.update', $pejabat->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Nama Jabatan</label>
                        <input type="text" name="nama_jabatan" class="form-control" value="{{ $pejabat->nama_jabatan }}">
                    </div>
                    <div class="form-group">
                        <label>Bidang</label>
                        <input type="text" name="bidang" class="form-control" value="{{ $pejabat->bidang }}">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
