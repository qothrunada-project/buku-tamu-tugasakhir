<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Buku Tamu</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">

    <div class="card shadow w-100" style="max-width: 500px;">
        <div class="text-center mt-3">
            <h4 class="fw-bold text-success">Form Tamu DLH Kab. Tegal</h4>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success text-center">{{ session('success') }}</div>
            @endif
            <form action="{{ route('formtamu.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nama" class="form-label small">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="telepon" class="form-label small">Nomor Telepon</label>
                    <input type="text" name="telepon" id="telepon" class="form-control" maxlength="13">
                </div>
                <div class="mb-3">
                    <label for="instansi" class="form-label small">Instansi</label>
                    <input type="text" name="instansi" id="instansi" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="id_pejabat" class="form-label small">Pejabat Yang Dituju</label>
                    <select name="id_pejabat" id="id_pejabat" class="form-control" required>
                        <option value="">
                            -- Pilih Pejabat --
                        </option>
                        @foreach ($pejabat as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->nama_jabatan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="id_tujuan" class="form-label small">Tujuan Kunjungan</label>
                    <select name="id_tujuan" id="id_tujuan" class="form-control" required>
                        <option value="">
                            -- Pilih Tujuan --
                        </option>
                        @foreach ($tujuan as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->nama_tujuan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="keperluan" class="form-label">Keperluan</label>
                    <textarea name="keperluan" id="keperluan" rows="3" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn btn-success w-100 fw-bold">
                    Kirim
                </button>
            </form>
        </div>
    </div>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
