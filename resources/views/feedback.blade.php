<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Feedback Pelayanan - SILATAMU DLH Kabupaten Tegal</title>

    <link rel="icon" href="{{ asset('frontend/image/logo-dlh.png') }}" type="image">

    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/linericon/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/feedback.css') }}">
</head>

<body>
    <div class="feedback-page">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="feedback-card">
                        <div class="feedback-header text-center">
                            <h2>Feedback Pelayanan</h2>
                            <p class="mb-0">Silakan pilih tingkat kepuasan pelayanan Anda</p>
                        </div>

                        <div class="feedback-body">
                            <div class="guest-info-box">
                                <p><strong>Nama:</strong> {{ $tamu->nama }}</p>
                                <p><strong>Instansi:</strong> {{ $tamu->instansi ?? '-' }}</p>
                                <p><strong>Tanggal:</strong> {{ $tamu->tanggal_kunjungan }}</p>
                                <p><strong>Tujuan:</strong> {{ $tamu->tujuan->nama_tujuan ?? '-' }}</p>
                                <p class="mb-0"><strong>Pejabat:</strong> {{ $tamu->pejabat->nama_jabatan ?? '-' }}
                                </p>
                            </div>

                            <div class="feedback-button-group">
                                <button type="button" class="feedback-btn" data-feedback="sangat_tidak_puas">
                                    Sangat Tidak Puas
                                </button>

                                <button type="button" class="feedback-btn" data-feedback="tidak_puas">
                                    Tidak Puas
                                </button>

                                <button type="button" class="feedback-btn" data-feedback="biasa">
                                    Biasa Saja
                                </button>

                                <button type="button" class="feedback-btn" data-feedback="puas">
                                    Puas
                                </button>

                                <button type="button" class="feedback-btn" data-feedback="sangat_puas">
                                    Sangat Puas
                                </button>
                            </div>

                            <div class="text-center mt-4">
                                <a href="{{ route('frontend.index') }}" class="btn btn-secondary">
                                    Kembali ke Beranda
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('frontend/js/jquery-3.2.1.min.js') }}"></script>
    <script src="{{ asset('frontend/js/popper.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const feedbackButtons = document.querySelectorAll('.feedback-btn');

            feedbackButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const feedbackValue = this.dataset.feedback;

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
                            return fetch("{{ route('feedback.store') }}", {
                                    method: "POST",
                                    headers: {
                                        "Content-Type": "application/json",
                                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                                    },
                                    body: JSON.stringify({
                                        tamu_id: {{ $tamu->id }},
                                        feedback: feedbackValue,
                                        saran: saran
                                    })
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (!data.success) {
                                        throw new Error(data.message ||
                                            'Gagal menyimpan feedback');
                                    }
                                    return data;
                                })
                                .catch(error => {
                                    Swal.showValidationMessage(error.message);
                                });
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Terima kasih',
                                text: 'Feedback dan saran berhasil dikirim.',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                window.location.href =
                                    "{{ route('frontend.index') }}";
                            });
                        }
                    });
                });
            });
        });
    </script>
</body>

</html>
