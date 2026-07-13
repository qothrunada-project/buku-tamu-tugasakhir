<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Sistem Layanan Tamu</title>
    <link rel="icon" href="{{ asset('image/logo-dlh.png') }}" type="image/png">

    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/fontawesome/css/all.min.css') }}">

    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('backend/assets/modules/bootstrap-social/bootstrap-social.css') }}">

    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/components.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/custom-login.css') }}">


    <!-- Start GA -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-94034622-3"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'UA-94034622-3');
    </script>
    <!-- /END GA -->
</head>

<body>
    <div id="app">
        <section class="section">
            <div class="container">
                <div class="row">
                    <div
                        class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
                        <div class="login-brand d-flex flex-column align-items-center justify-content-center">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('image/logo-dlh.png') }}" alt="logo" width="90"
                                    class="shadow-light rounded-circle mr-2">
                                <p class="mb-0 font-weight-bold h5">
                                    <strong>SILATamu</strong> <br>
                                    <small class="text-muted" style="font-size: 12px;">
                                        Dinas Lingkungan Hidup Kabupaten Tegal
                                    </small>
                                </p>
                            </div>
                        </div>
                        <div class="card card-primary" style="border: 2px solid #228B22; border-radius: 10px;">
                            <div class="card-body text-center text-dark">
                                <h5><strong>Selamat Datang!</strong></h5>
                                <form method="POST" action="{{ route('backend.login') }}" class="needs-validation"
                                    novalidate="">
                                    @csrf
                                    <div class="form-group text-left mb-2">
                                        <label for="username" class="font-weight-bold">Username</label>
                                        <input id="username" type="text" class="form-control" name="username"
                                            tabindex="1" required autofocus placeholder="Masukkan username">
                                        <div class="invalid-feedback">
                                            Silakan isi username anda
                                        </div>
                                        @error('username')
                                            <span class="invalid-feedback alert-danger" role="alert">
                                                {{ $message }}
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group text-left mb-2">
                                        <label for="password" class="control-label font-weight-bold">Password</label>
                                        <div class="input-group">
                                            <input id="password" type="password" class="form-control" name="password"
                                                tabindex="2" required placeholder="Masukkan password">
                                            <div class="input-group-append">
                                                <span class="input-group-text bg-white border-left-0"
                                                    id="togglePassword" style="cursor:pointer;">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <small id="passwordHelp" class="text-danger" style="display:none;">
                                            Password minimal 12 karakter
                                        </small>
                                        @error('password')
                                            <span class="invalid-feedback d-block alert-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group text-center">
                                        <div class="captcha-wrapper d-flex justify-content-center align-items-center mb-2"
                                            style="gap: 8px;">
                                            <img src="{{ captcha_src('default') }}" id="captcha-img" alt="captcha"
                                                class="captcha-img rounded" style="height: 45px;">
                                            <button type="button" id="reload-captcha"
                                                class="btn btn-sm btn-light border d-flex align-items-center justify-content-center"
                                                style="height: 38px; width: 38px;">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>
                                        <input type="text" name="captcha" class="form-control text-center mt-2"
                                            placeholder="Masukkan teks di atas">
                                        @error('captcha')
                                            <span class="invalid-feedback d-block text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-0" style="margin-top: 15px;">
                                        <button type="submit" class="btn btn-primary btn-lg btn-block" tabindex="4">
                                            Login
                                        </button>
                                    </div>
                                </form>
                                @if (session('error'))
                                    <div class="text-danger mt-3">
                                        {{ session('error') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- General JS Scripts -->
    <script src="{{ asset('backend/assets/modules/jquery.min.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/popper.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/tooltip.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/nicescroll/jquery.nicescroll.min.js') }}"></script>
    <script src="{{ asset('backend/assets/modules/moment.min.js') }}"></script>
    <script src="{{ asset('backend/assets/js/stisla.js') }}"></script>

    <!-- JS Libraies -->

    <!-- Page Specific JS File -->

    <!-- Template JS File -->
    <script src="{{ asset('backend/assets/js/scripts.js') }}"></script>
    <script src="{{ asset('backend/assets/js/custom.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const password = document.getElementById("password");
            const passwordHelp = document.getElementById("passwordHelp");
            password.addEventListener("input", function() {
                const val = password.value;
                // Regex syarat password
                const strongPassword =
                    /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{12,}$/;
                // Jika kosong → tidak tampil apa-apa
                if (val.trim().length === 0) {
                    passwordHelp.style.display = "none";
                    password.classList.remove("is-invalid");
                    return;
                }
                // Jika tidak sesuai regex → tampilkan 1 pesan merah
                if (!strongPassword.test(val)) {
                    passwordHelp.style.display = "block";
                    password.classList.add("is-invalid");
                } else {
                    // Jika valid → sembunyikan pesan
                    passwordHelp.style.display = "none";
                    password.classList.remove("is-invalid");
                }
            });
        });
    </script>

    <script>
        document.getElementById("togglePassword").addEventListener("click", function() {
            const passwordInput = document.getElementById("password");
            const icon = this.querySelector("i");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                passwordInput.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        });
    </script>

    <script>
        const reloadCaptchaBtn = document.getElementById('reload-captcha');
        const captchaImg = document.getElementById('captcha-img');
        const form = document.querySelector('form');
        const username = document.getElementById('username');
        const password = document.getElementById('password');

        function reloadCaptcha() {
            captchaImg.src = "{{ captcha_src('default') }}?" + new Date().getTime();
        }
        reloadCaptchaBtn.addEventListener('click', reloadCaptcha);
        form.addEventListener('submit', function(e) {
            let valid = true;
            // Reset status error
            username.classList.remove('is-invalid');
            password.classList.remove('is-invalid');
            // Cek username
            if (username.value.trim() === '') {
                username.classList.add('is-invalid');
                valid = false;
            }
            // Cek password
            if (password.value.trim() === '') {
                password.classList.add('is-invalid');
                valid = false;
            }
            // Kalau ada yang kosong, stop submit dan reload captcha
            if (!valid) {
                e.preventDefault();
                reloadCaptcha();
            }
        });
        // Hilangkan tanda merah kalau user mulai mengetik
        [username, password].forEach(input => {
            input.addEventListener('input', function() {
                if (this.value.trim() !== '') {
                    this.classList.remove('is-invalid');
                }
            });
        });
    </script>
</body>

</html>
