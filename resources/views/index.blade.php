<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="frontend/image/logo-dlh.png" type="image">
    <title>SILATAMU-DLHKab.Tegal</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/linericon/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/owl-carousel/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/bootstrap-datepicker/bootstrap-datetimepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/nice-select/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/owl-carousel/owl.carousel.min.css') }}">
    <!-- main css -->
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <!--================Header Area =================-->
    <header class="header_area">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a class="navbar-brand logo_h" href="{{ route('frontend.index') }}"><img
                        src="frontend/image/SILATAMU.png" alt="" width="230px"></a>
                <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <div class="collapse navbar-collapse offset" id="navbarSupportedContent">
                    <ul class="nav navbar-nav menu_nav ml-auto align-items-center">
                        <li class="nav-item active">
                            <a class="nav-link" href="{{ route('frontend.index') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#about">Tentang Kami</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#contact">Kontak Kami</a>
                        </li>
                        <li class="nav-item submenu dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" role="button"
                                aria-haspopup="true" aria-expanded="false">Website <i class="fas fa-caret-down ml-1"
                                    style="font-size: 0.7rem;"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="nav-item"><a class="nav-link" href="https://dlh.tegalkab.go.id/">DLH</a></li>
                                <li class="nav-item"><a class="nav-link" href="https://ppiddlh-tegalkab.my.id">PPID</a>
                                </li>
                                <li class="nav-item"><a class="nav-link"
                                        href="https://sepakat.tegalkab.go.id/form/responden/MTg=">Sepakat Kab. Tegal</a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('backend.login') }}">Masuk</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>
    <!--================Header Area =================-->

    <!--================Banner Area =================-->
    <section class="banner_area">
        <div class="booking_table d_flex align-items-center">
            <div class="overlay"></div>
            <div class="container">
                <div class="banner_content text-center">
                    <h6>Selamat Datang di</h6>
                    <h2>Dinas Lingkungan Hidup <br>Kabupaten Tegal</h2>
                    <p>Menjadi instansi yang Handal dalam Pengelolaan Lingkungan Hidup Menuju Terwujudnya Pembangunan
                        Berkelanjutan di Kabupaten Tegal
                        .</p>
                    <a href="{{ route('formtamu.create') }}" class="btn theme_btn button_hover">Isi Form Tamu</a>
                </div>
            </div>
        </div>
    </section>
    <!--================Banner Area =================-->

    <!--================ About History Area  =================-->
    <section id="about" class="about_history_area section_gap">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="about_content text-center">
                        <h2 class="title title_color">Tentang Kami <br>Visi & Misi</h2>
                        <p style="text-align: left; line-height: 1.8; font-size: 16px;">
                            <strong>Visi</strong> Badan Lingkungan Hidup Kabupaten Tegal adalah
                            <em>“Menjadi Instansi yang Handal dalam Pengelolaan Lingkungan Hidup Menuju Pembangunan yang
                                Berkelanjutan yang berwawasan lingkungan”</em>.
                            <br><br>
                            <strong>Misi</strong> Badan Lingkungan Hidup Kabupaten Tegal sebagai berikut:
                            <br>1. Mengembangkan sumber daya aparatur dan masyarakat di bidang pengelolaan lingkungan
                            hidup dan sumber daya alam.
                            <br>2. Melaksanakan upaya pengendalian yang meliputi pencegahan, penanggulangan dan
                            pemulihan terhadap pencemaran dan kerusakan lingkungan hidup.
                            <br>3. Melaksanakan dan menilai pengkajian dampak lingkungan hidup.
                            <br>4. Mengembangkan kapasitas, sarana dan teknologi lingkungan untuk pengendalian
                            pencemaran dan kerusakan lingkungan hidup.
                            <br>5. Melaksanakan pengawasan dan penegakan hukum lingkungan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================ About History Area  =================-->

    <!--================Contact & Footer Area =================-->
    <footer id="contact" class="footer-area section_gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4 d-flex align-items-center">
                    <div class="contact_info">
                        <div class="info_item">
                            <i class="lnr lnr-home"></i>
                            <h6 class="text-white">Dinas Lingkungan Hidup</h6>
                            <p>Jalan Professor Muhammad Yamin, Kudaile, Kecamatan Slawi, Kabupaten Tegal, Jawa Tengah
                                52413
                            </p>
                        </div>
                        <div class="info_item">
                            <i class="lnr lnr-phone-handset"></i>
                            <h6 class="text-white">(0283) 491159</h6>
                            <p>Buka Senin sampai Jum’at <br>jam 07.00 - 16.30</p>
                        </div>
                        <div class="info_item">
                            <i class="lnr lnr-envelope"></i>
                            <h6 class="text-white">dlhkabtegal@gmail.com</h6>
                            <p>Kirim pertanyaan kapan saja!</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 col-md-6 col-sm-12 mb-4">
                    <div class="map-container" style="width:100%; height:100%;">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.305979976753!2d109.13207487399808!3d-6.97318139302751!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6fbee15daca239%3A0xeff0d6a2ee7feadb!2sDinas%20Lingkungan%20Hidup%20Kabupaten%20Tegal!5e0!3m2!1sid!2sid!4v1758595715302!5m2!1sid!2sid"
                            width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
            <div class="border_line"></div>
            <div class="row footer-bottom d-flex justify-content-between align-items-center">
                <p class="col-lg-8 col-sm-12 footer-text m-0 text-white">
                    Copyright &copy;
                    <script>
                        document.write(new Date().getFullYear());
                    </script>
                    | <a href="https://dlh.tegalkab.go.id/" target="_blank">Dinas Lingkungan Hidup Kabupaten Tegal</a>
                </p>
                <div class="col-lg-4 col-sm-12 footer-social text-lg-right text-center">
                    <a href="https://web.facebook.com/DLHKABTEGAL.ID?ref=pages_you_manage#"><i
                            class="fa-brands fa-facebook"></i></a>
                    <a href="https://x.com/dlhkabtegal"><i class="fa-brands fa-twitter"></i></a>
                    <a href="https://www.instagram.com/dlhkabtegal/"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.youtube.com/@dlhkabupatentegal"><i class="fa-brands fa-youtube"></i></a>
                    <a href="https://www.tiktok.com/@dlhkabtegal"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
        </div>
    </footer>
    <!--================ End Contact Area =================-->

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="{{ asset('frontend/js/jquery-3.2.1.min.js') }}"></script>
    <script src="{{ asset('frontend/js/popper.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/vendors/owl-carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.ajaxchimp.min.js') }}"></script>
    <script src="{{ asset('frontend/js/mail-script.js') }}"></script>
    <script src="{{ asset('frontend/vendors/bootstrap-datepicker/bootstrap-datetimepicker.min.js') }}"></script>
    <script src="{{ asset('frontend/vendors/nice-select/js/jquery.nice-select.js') }}"></script>
    <script src="{{ asset('frontend/js/mail-script.js') }}"></script>
    <script src="{{ asset('frontend/js/stellar.js') }}"></script>
    <script src="{{ asset('frontend/vendors/lightbox/simpleLightbox.min.js') }}"></script>
    <script src="{{ asset('frontend/js/custom.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success') && session('just_submitted') && session('bukti_tamu_id'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    icon: 'success',
                    confirmButtonText: 'Lihat Bukti Kunjungan',
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('bukti_kunjungan', session('bukti_tamu_id')) }}";
                    }
                });
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                title: "Oops!",
                text: "{{ session('error') }}",
                icon: "error",
                confirmButtonText: "OK",
                allowOutsideClick: false,
                allowEscapeKey: false
            });
        </script>
        {{-- {{ session()->forget('error') }} --}}
    @endif

</body>

</html>
