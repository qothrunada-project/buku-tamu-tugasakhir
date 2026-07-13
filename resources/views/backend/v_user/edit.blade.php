@extends('backend.v_layouts.app')

@section('content')
    <div class="section-header">
        <h1>Edit User</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active"><a href="{{ route('backend.beranda') }}">Dashboard</a></div>
            <div class="breadcrumb-item active"><a href="{{ route('user.index') }}">Data User</a></div>
            <div class="breadcrumb-item">Edit User</div>
        </div>
    </div>

    <div class="section-body">
        <div class="card">
            <div class="card-body">
                <h5>Form Edit User</h5>
                <form action="{{ route('user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama', $user->nama) }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                            value="{{ old('username', $user->username) }}" required>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>HP</label>
                        <input type="text" name="hp" class="form-control @error('hp') is-invalid @enderror"
                            value="{{ old('hp', $user->hp) }}" required>
                        @error('hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Password (kosongkan jika tidak diganti)</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password"
                                class="form-control @error('password') is-invalid @enderror">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <small id="passwordHelp" class="text-muted" style="display:none;">
                            Minimal 12 karakter, harus mengandung huruf besar, huruf kecil, angka & simbol.
                        </small>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="confirmPassword"
                                class="form-control @error('password_confirmation') is-invalid @enderror">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirm">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <small id="confirmHelp" class="text-muted" style="display:none;">
                            Konfirmasi password harus sama dengan password.
                        </small>
                        @error('password_confirmation')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" class="form-control @error('role') is-invalid @enderror" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="0" {{ old('role', $user->role) == '0' ? 'selected' : '' }}>Super Admin
                            </option>
                            <option value="1" {{ old('role', $user->role) == '1' ? 'selected' : '' }}>Petugas</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="1" {{ old('status', $user->status) == '1' ? 'selected' : '' }}>Aktif
                            </option>
                            <option value="0" {{ old('status', $user->status) == '0' ? 'selected' : '' }}>Nonaktif
                            </option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>

    <script>
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirmPassword');

        const passwordHelp = document.getElementById('passwordHelp');
        const confirmHelp = document.getElementById('confirmHelp');

        const togglePassword = document.getElementById('togglePassword');
        const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');

        togglePasswordConfirm.addEventListener('click', function() {
            const type = confirmPassword.type === "password" ? "text" : "password";
            confirmPassword.type = type;
            this.querySelector("i").classList.toggle("fa-eye-slash");
        });

        // Validasi password (jika diisi)
        password.addEventListener('input', function() {
            const val = this.value.trim();

            if (val.length > 0 && val.length < 12) {
                passwordHelp.style.display = "block";
            } else {
                passwordHelp.style.display = "none";
            }

            // Refresh validasi konfirmasi
            if (confirmPassword.value.trim().length > 0) {
                checkConfirm();
            }
        });

        // Validasi konfirmasi password
        confirmPassword.addEventListener('input', checkConfirm);

        function checkConfirm() {
            if (confirmPassword.value !== password.value) {
                confirmHelp.style.display = "block";
            } else {
                confirmHelp.style.display = "none";
            }
        }
    </script>
@endsection
