@extends('backend.v_layouts.app')

@section('content')
    <div class="section-header">
        <h1>Data Pejabat</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active">
                <a href="{{ route('backend.beranda') }}">Dashboard</a>
            </div>
            <div class="breadcrumb-item">Data Pejabat</div>
        </div>
    </div>

    <div class="section-body">
        <div class="mb-3">
            @if (Auth::user()->role == 0)
                <a href="{{ route('pejabat.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Pejabat
                </a>
            @endif
        </div>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-md w-100">

                        <thead>
                            <tr class="text-center">
                                <th width="70">No</th>
                                <th>Nama Jabatan</th>
                                <th>Bidang</th>
                                <th width="180">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($pejabat as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $item->nama_jabatan }}</td>

                                    <td>{{ $item->bidang }}</td>

                                    <td class="text-center">

                                        @if (Auth::user()->role == 0)
                                            <a href="{{ route('pejabat.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>

                                            <form action="{{ route('pejabat.destroy', $item->id) }}" method="POST"
                                                class="d-inline">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin mau hapus data ini?')">

                                                    <i class="fas fa-trash"></i> Hapus

                                                </button>

                                            </form>
                                        @else
                                            <span class="badge badge-info">
                                                Hanya Melihat
                                            </span>
                                        @endif

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>

        </div>

    </div>
@endsection
