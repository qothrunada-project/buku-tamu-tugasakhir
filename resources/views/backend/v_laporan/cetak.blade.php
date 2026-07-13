<!DOCTYPE html>
<html>

<head>
    <title>Laporan Tamu</title>
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/bootstrap/css/bootstrap.min.css') }}">
</head>

<body onload="window.print()">

    <div class="container mt-5">

        <div class="d-flex align-items-center justify-content-center mb-3">
            <img src="{{ asset('image/logo-kabtegal.png') }}" width="85" class="mx-3">

            <div class="text-center">
                <h3 class="mb-1">
                    Laporan Data Tamu<br>
                    Dinas Lingkungan Hidup Kabupaten Tegal
                </h3>

                <p class="mb-0" style="font-size: 14px;">
                    Jalan Professor Muhammad Yamin, Kudaile, Kec. Slawi, Kabupaten Tegal, Jawa Tengah 52413<br>
                    Email: dlh@tegalkab.go.id | Telepon: (0283) 491159
                </p>
            </div>

            <img src="{{ asset('image/logo-dlh.png') }}" width="105" class="mx-3">
        </div>

        <hr>

        <p class="text-right">
            Periode:
            {{ \Carbon\Carbon::parse($request->tanggal_awal)->format('d-m-Y') }}
            s/d
            {{ \Carbon\Carbon::parse($request->tanggal_akhir)->format('d-m-Y') }}
        </p>

        <table class="table table-bordered table-striped w-100">

            <thead>
                <tr style="text-align:center;">
                    <th>No</th>
                    <th>Nama</th>
                    <th>Telepon</th>
                    <th>Instansi</th>
                    <th>Yang Dituju</th>
                    <th>Tujuan Kunjungan</th>
                    <th>Tanggal Kunjungan</th>
                    <th>Keperluan</th>
                    <th>Feedback</th>
                    <th>Saran</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($tamu as $index => $item)
                    <tr>
                        <td style="text-align:center;">{{ $index + 1 }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->telepon }}</td>
                        <td>{{ $item->instansi }}</td>
                        <td>{{ $item->pejabat->nama_jabatan ?? '-' }}</td>
                        <td>{{ $item->tujuan->nama_tujuan ?? '-' }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->format('d/m/Y') }}
                        </td>
                        <td>{{ $item->keperluan }}</td>
                        <td style="text-align:center;">
                            {{ $item->feedback ?? '-' }}
                        </td>
                        <td style="text-align:center;">
                            {{ $item->saran ?? '-' }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" style="text-align:center;">
                            Tidak ada data tamu pada periode ini
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>
        <hr>

        <div style="font-size:12px; color:#666;">
            <strong>Informasi Cetak</strong><br>
            Dicetak pada :
            {{ now()->timezone('Asia/Jakarta')->format('d F Y H:i') }} WIB
            <br>Dicetak oleh : {{ Auth::user()->nama }}
        </div>
    </div>
</body>

</html>
