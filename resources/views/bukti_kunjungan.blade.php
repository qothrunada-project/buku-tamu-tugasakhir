<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti Kunjungan - SILATAMU</title>

    <link rel="icon" href="{{ asset('image/logo-dlh.png') }}">

    <!-- Bootstrap & Stisla -->
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/bukti_kunjungan.css') }}">
</head>

<body>

    <div id="app">
        <section class="section">
            <div class="page-center">

                <div class="col-12 col-sm-10 col-md-7 col-lg-5">

                    <!-- CARD -->
                    <div class="card card-primary" style="border:2px solid #228B22; border-radius:10px;">

                        <div class="card-body">

                            <!-- BRAND -->
                            <div class="text-center mb-3">
                                <div class="d-flex align-items-center justify-content-center">
                                    <img src="{{ asset('image/logo-dlh.png') }}" width="55"
                                        class="rounded-circle shadow mr-2">

                                    <div class="text-left">
                                        <strong>SILATAMU</strong><br>
                                        <small class="text-muted" style="font-size:12px;">
                                            Dinas Lingkungan Hidup Kabupaten Tegal
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!-- SUCCESS TEXT -->
                            <div class="text-center mb-3">
                                <h5 class="mb-2 title-main">
                                    Terima kasih telah berkunjung
                                </h5>

                                <small class="text-muted d-block">
                                    Data kunjungan Anda telah berhasil tersimpan
                                    di sistem buku tamu Dinas Lingkungan Hidup Kabupaten Tegal.
                                </small>
                            </div>

                            <!-- DETAIL -->
                            <div class="detail-card">

                                <div class="detail-row">
                                    <span class="label">Nama Tamu</span>
                                    <span class="value">{{ $tamu->nama }}</span>
                                </div>

                                <div class="detail-row">
                                    <span class="label">Instansi</span>
                                    <span class="value">{{ $tamu->instansi ?: '-' }}</span>
                                </div>

                                <div class="detail-row">
                                    <span class="label">Tanggal</span>
                                    <span class="value">
                                        {{ \Carbon\Carbon::parse($tamu->tanggal_kunjungan)->format('d-m-Y') }}
                                    </span>
                                </div>

                                <div class="detail-row">
                                    <span class="label">Yang Dituju</span>
                                    <span class="value">{{ $tamu->pejabat->nama_jabatan ?? '-' }}</span>
                                </div>

                                <div class="detail-row">
                                    <span class="label">Keperluan</span>
                                    <span class="value">{{ $tamu->keperluan }}</span>
                                </div>

                            </div>

                            <!-- FEEDBACK -->
                            <div class="text-center mt-3">
                                <small class="text-muted d-block mb-1">
                                    Mohon isi feedback dan saran pelayanan DLH Kabupaten Tegal melalui tautan berikut:
                                </small>

                                <button type="button" id="btnFeedbackLink" class="btn btn-link p-0">
                                    Klik di sini untuk mengisi feedback dan saran
                                </button>
                            </div>

                            <!-- BUTTON -->
                            <div class="text-center mt-4">
                                <button class="btn btn-success btn-sm" onclick="window.print()">
                                    <i class="fas fa-download"></i> Simpan
                                </button>

                                <a href="{{ route('frontend.index') }}" class="btn btn-secondary btn-sm">
                                    Beranda
                                </a>
                            </div>

                        </div>
                    </div>

                </div>

            </div>
        </section>
    </div>

    <!-- JS -->
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .swal2-close {
            font-size: 25px !important;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnFeedbackLink = document.getElementById('btnFeedbackLink');

            if (btnFeedbackLink) {
                btnFeedbackLink.addEventListener('click', function() {
                    Swal.fire({
                        title: 'Bagaimana pengalaman Anda?',
                        html: `
                            <div id="feedback-options" style="display:flex; flex-direction:column; gap:10px; margin-top:15px;">
                                <button type="button" class="btn btn-outline-success feedback-option" data-value="sangat_puas">Sangat Puas</button>
                                <button type="button" class="btn btn-outline-primary feedback-option" data-value="puas">Puas</button>
                                <button type="button" class="btn btn-outline-secondary feedback-option" data-value="biasa">Biasa Saja</button>
                                <button type="button" class="btn btn-outline-warning feedback-option" data-value="tidak_puas">Tidak Puas</button>
                                <button type="button" class="btn btn-outline-danger feedback-option" data-value="sangat_tidak_puas">Sangat Tidak Puas</button>
                            </div>
                        `,
                        showConfirmButton: false,
                        showCloseButton: true,
                        didOpen: () => {
                            const options = document.querySelectorAll('.feedback-option');

                            options.forEach(option => {
                                option.addEventListener('click', function() {
                                    const selectedFeedback = this.dataset.value;

                                    Swal.fire({
                                        title: 'Saran Anda',
                                        input: 'textarea',
                                        inputPlaceholder: 'Silakan tulis saran atau masukan Anda...',
                                        inputAttributes: {
                                            'aria-label': 'Silakan tulis saran atau masukan Anda'
                                        },
                                        showCloseButton: true, // <-- Tambahkan di sini
                                        showCancelButton: true,
                                        confirmButtonText: 'Kirim',
                                        cancelButtonText: 'Batal',
                                        preConfirm: (saran) => {
                                            return fetch(
                                                    "{{ route('feedback.store') }}", {
                                                        method: "POST",
                                                        headers: {
                                                            "Content-Type": "application/json",
                                                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                                        },
                                                        body: JSON
                                                            .stringify({
                                                                tamu_id: "{{ $tamu->id }}",
                                                                feedback: selectedFeedback,
                                                                saran: saran
                                                            })
                                                    })
                                                .then(response =>
                                                    response.json())
                                                .then(data => {
                                                    if (!data
                                                        .success
                                                    ) {
                                                        throw new Error(
                                                            data
                                                            .message ||
                                                            'Gagal menyimpan feedback'
                                                        );
                                                    }
                                                    return data;
                                                })
                                                .catch(error => {
                                                    Swal.showValidationMessage(
                                                        error
                                                        .message
                                                    );
                                                });
                                        }
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            Swal.fire({
                                                icon: 'success',
                                                title: 'Terima kasih',
                                                text: 'Feedback dan saran berhasil dikirim.',
                                                confirmButtonText: 'OK',
                                                allowOutsideClick: false,
                                                allowEscapeKey: false
                                            }).then(() => {
                                                window.location
                                                    .href =
                                                    "{{ route('frontend.index') }}";
                                            });
                                        }
                                    });
                                });
                            });
                        }
                    });
                });
            }
        });
    </script>

</body>

</html>
