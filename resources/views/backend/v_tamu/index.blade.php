@extends('backend.v_layouts.app')
@section('content')
    <div class="section-header">
        <h1>Data Tamu</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active">
                <a href="{{ route('backend.beranda') }}">Dashboard</a>
            </div>
            <div class="breadcrumb-item">Data Tamu</div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('tamu.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Tamu
        </a>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tamuTable" class="table table-striped table-bordered table-sm w-100">
                        <thead class="text-center">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Telepon</th>
                                <th>Instansi</th>
                                <th>Tanggal_Kunjungan</th>
                                <th>Pejabat</th>
                                <th>Tujuan</th>
                                <th>Keperluan</th>
                                <th>Feedback</th>
                                <th>Saran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($tamu as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->telepon }}</td>
                                    <td>{{ $item->instansi }}</td>
                                    <td>
                                        {{ $item->tanggal_kunjungan ? \Carbon\Carbon::parse($item->tanggal_kunjungan)->format('d-m-Y') : '-' }}
                                    </td>
                                    <td>{{ $item->pejabat->nama_jabatan ?? '-' }}
                                    </td>
                                    <td>{{ $item->tujuan->nama_tujuan ?? '-' }}
                                    </td>
                                    <td>{{ $item->keperluan }}</td>
                                    <td class="text-center">

                                        @if ($item->feedback == 'sangat_puas')
                                            <span class="badge badge-success">
                                                Sangat Puas
                                            </span>
                                        @elseif ($item->feedback == 'puas')
                                            <span class="badge badge-info">
                                                Puas
                                            </span>
                                        @elseif ($item->feedback == 'biasa')
                                            <span class="badge badge-secondary">
                                                Biasa
                                            </span>
                                        @elseif ($item->feedback == 'tidak_puas')
                                            <span class="badge badge-warning">
                                                Tidak Puas
                                            </span>
                                        @elseif ($item->feedback == 'sangat_tidak_puas')
                                            <span class="badge badge-danger">
                                                Sangat Tidak Puas
                                            </span>
                                        @else
                                            -
                                        @endif

                                    </td>
                                    <td>{{ $item->saran ? $item->saran : '-' }}</td>
                                    <td>
                                        <a href="{{ route('tamu.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        @if (Auth::user()->role == 0)
                                            <form action="{{ route('tamu.destroy', $item->id) }}" method="POST"
                                                class="delete-form d-inline">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">

                                                    <i class="fas fa-trash"></i> Hapus

                                                </button>

                                            </form>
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
