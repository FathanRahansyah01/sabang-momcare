@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-lg mt-5">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="font-weight-light my-2"><i class="fas fa-heartbeat"></i> SABANG-MOMCARE</h3>
                    <p class="mb-0">Sistem Telemedicine Ibu Hamil</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="form-floating mb-3">
                            <select name="role" class="form-select" id="inputRole" required>
                                <option value="" disabled selected>Pilih Role...</option>
                                <option value="admin">Admin</option>
                                <option value="dokter">Dokter/Bidan</option>
                                <option value="pasien">Pasien (Ibu Hamil)</option>
                            </select>
                            <label for="inputRole">Login Sebagai</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input class="form-control" id="inputEmail" type="email" name="email" placeholder="name@example.com" required />
                            <label for="inputEmail">Email address</label>
                        </div>
                        <div class="form-floating mb-3 position-relative">
                            <input class="form-control" id="inputPassword" type="password" name="password" placeholder="Password" required style="padding-right: 40px;"/>
                            <label for="inputPassword">Password</label>
                            <span class="position-absolute top-50 end-0 translate-middle-y me-3" style="cursor: pointer;" onclick="togglePassword('inputPassword', 'iconPassword')">
                                <i class="fas fa-eye" id="iconPassword"></i>
                            </span>
                        </div>
                        <div class="d-grid mt-4 mb-0">
                            <button class="btn btn-primary btn-block py-2" type="submit">Login</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center py-3">
                    <div class="small"><a href="{{ route('register') }}">Belum punya akun pasien? Daftar disini!</a></div>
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
