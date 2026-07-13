<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Bukti Kunjungan - SILATAMU DLH Kabupaten Tegal</title>

    <link rel="icon" href="{{ asset('frontend/image/logo-dlh.png') }}" type="image">
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/bukti_kunjungan.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <section class="bukti-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="bukti-card">

                        <div class="bukti-header text-center">
                            <h2>Bukti Kunjungan Tamu</h2>
                            <p>SILATAMU - Dinas Lingkungan Hidup Kabupaten Tegal</p>
                        </div>
                        <div class="bukti-body" id="areaBukti">

                            <div class="success-box">
                                <div class="success-title kanan">
                                    Terima kasih telah berkunjung
                                </div>

                                <div class="success-text">
                                    Data kunjungan Anda telah berhasil tersimpan di sistem buku tamu
                                    Dinas Lingkungan Hidup Kabupaten Tegal.
                                </div>
                            </div>

                            <!-- DETAIL KUNJUNGAN -->
                            <div class="section-title mt-4" style="font-weight:700; ">
                                Detail Kunjungan
                            </div>

                            <div class="detail-card">

                                <div class="detail-row">
                                    <span class="label">Nama Tamu</span>
                                    <span class="equal">:</span>
                                    <span class="value">{{ $tamu->nama }}</span>
                                </div>

                                <div class="detail-row">
                                    <span class="label">Instansi</span>
                                    <span class="equal">:</span>
                                    <span class="value">{{ $tamu->instansi ?: '-' }}</span>
                                </div>

                                <div class="detail-row">
                                    <span class="label">Tanggal</span>
                                    <span class="equal">:</span>
                                    <span
                                        class="value">{{ \Carbon\Carbon::parse($tamu->tanggal_kunjungan)->format('d-m-Y') }}</span>
                                </div>

                                <div class="detail-row">
                                    <span class="label">Yang Dituju</span>
                                    <span class="equal">:</span>
                                    <span class="value">{{ $tamu->pejabat->nama_jabatan ?? '-' }}</span>
                                </div>

                                <div class="detail-row">
                                    <span class="label">Keperluan</span>
                                    <span class="equal">:</span>
                                    <span class="value">{{ $tamu->keperluan }}</span>
                                </div>

                            </div>

                            <!-- NOTE -->
                            <div class="note-box mt-4">
                                <p class="mb-2">
                                    Mohon simpan bukti kunjungan ini. Bukti ini dapat digunakan sebagai tanda bahwa data
                                    kunjungan Anda telah tercatat pada sistem SILATAMU DLH Kabupaten Tegal.
                                </p>

                                <p class="mb-0">
                                    Mohon isi feedback dan saran pelayanan DLH Kabupaten Tegal melalui tautan
                                    berikut:<br>
                                    <a href="javascript:void(0)" id="btnFeedbackLink">
                                        Klik di sini untuk mengisi feedback dan saran
                                    </a>
                                </p>
                            </div>

                        </div>
                        <div class="bukti-footer-actions no-print d-flex justify-content-center gap-2 mt-4">
                            <button type="button" class="btn btn-sm btn-success px-3" onclick="window.print()">
                                <i class="fas fa-download me-1"></i> Simpan
                            </button>
                            <a href="{{ route('frontend.index') }}" class="btn btn-sm btn-outline-secondary px-3">
                                <i class="fas fa-home me-1"></i> Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="{{ asset('frontend/js/jquery-3.2.1.min.js') }}"></script>
    <script src="{{ asset('frontend/js/popper.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnFeedbackLink = document.getElementById('btnFeedbackLink');

            if (btnFeedbackLink) {
                btnFeedbackLink.addEventListener('click', function() {
                    Swal.fire({
                        title: 'Bagaimana pengalaman Anda?',
                        html: `
                            <div id="feedback-options" style="display:flex; flex-direction:column; gap:10px; margin-top:15px;">
                                <button type="button" class="btn btn-outline-danger feedback-option" data-value="sangat_tidak_puas">Sangat Tidak Puas</button>
                                <button type="button" class="btn btn-outline-warning feedback-option" data-value="tidak_puas">Tidak Puas</button>
                                <button type="button" class="btn btn-outline-secondary feedback-option" data-value="biasa">Biasa Saja</button>
                                <button type="button" class="btn btn-outline-primary feedback-option" data-value="puas">Puas</button>
                                <button type="button" class="btn btn-outline-success feedback-option" data-value="sangat_puas">Sangat Puas</button>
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
                                                                tamu_id: {
                                                                    {
                                                                        $tamu - > id
                                                                    }
                                                                },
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