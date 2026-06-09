@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-lg mt-5">
                <div class="card-header bg-success text-white text-center py-4">
                    <h3 class="font-weight-light my-2"><i class="fas fa-user-plus"></i> Registrasi Akun Baru</h3>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="form-floating mb-3">
                            <select name="role" class="form-select" id="inputRole" required>
                                <option value="" disabled selected>Pilih Role...</option>
                                <option value="pasien">Pasien (Ibu Hamil)</option>
                                <option value="dokter">Dokter / Bidan</option>
                            </select>
                            <label for="inputRole">Daftar Sebagai</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" id="inputName" type="text" name="name" placeholder="Nama Lengkap" required />
                            <label for="inputName">Nama Lengkap</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" id="inputEmail" type="email" name="email" placeholder="name@example.com" required />
                            <label for="inputEmail">Email address</label>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3 mb-md-0 position-relative">
                                    <input class="form-control" id="inputPassword" type="password" name="password" placeholder="Create a password" required style="padding-right: 40px;"/>
                                    <label for="inputPassword">Password</label>
                                    <span class="position-absolute top-50 end-0 translate-middle-y me-3" style="cursor: pointer;" onclick="togglePassword('inputPassword', 'iconPassword')">
                                        <i class="fas fa-eye" id="iconPassword"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating mb-3 mb-md-0 position-relative">
                                    <input class="form-control" id="inputPasswordConfirm" type="password" name="password_confirmation" placeholder="Confirm password" required style="padding-right: 40px;"/>
                                    <label for="inputPasswordConfirm">Confirm Password</label>
                                    <span class="position-absolute top-50 end-0 translate-middle-y me-3" style="cursor: pointer;" onclick="togglePassword('inputPasswordConfirm', 'iconPasswordConfirm')">
                                        <i class="fas fa-eye" id="iconPasswordConfirm"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 mb-0">
                            <div class="d-grid"><button class="btn btn-success btn-block py-2" type="submit">Buat Akun</button></div>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center py-3">
                    <div class="small"><a href="{{ route('login') }}">Sudah punya akun? Ke halaman Login</a></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection
