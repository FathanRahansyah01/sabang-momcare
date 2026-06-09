<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SABANG-MOMCARE</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #2c3e50; }
        .sidebar a { color: #ecf0f1; text-decoration: none; padding: 10px 20px; display: block; }
        .sidebar a:hover { background-color: #34495e; }
        .navbar { background-color: #ffffff; box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        .content { padding: 20px; }
        .card { border-radius: 10px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,.1); }
    </style>
</head>
<body>
    @auth
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar text-white p-3" style="width: 250px;">
            <h4 class="text-center mb-4"><i class="fas fa-heartbeat text-danger"></i> MOMCARE</h4>
            <hr>
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="{{ route('admin.doctors') }}"><i class="fas fa-user-md"></i> Manajemen Dokter</a>
                <a href="{{ route('admin.patients') }}"><i class="fas fa-female"></i> Manajemen Pasien</a>
                <a href="{{ route('admin.assignments') }}"><i class="fas fa-link"></i> Plotting Dokter-Pasien</a>
                <a href="{{ route('admin.monitoring') }}"><i class="fas fa-file-medical"></i> Monitoring Sistem</a>
                <a href="{{ route('admin.consultations') }}"><i class="fas fa-comments"></i> Laporan Konsultasi</a>
            @elseif(auth()->user()->role === 'dokter')
                <a href="{{ route('doctor.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="{{ route('doctor.patients') }}"><i class="fas fa-procedures"></i> Pasien Saya</a>
                <a href="{{ route('doctor.follow_ups') }}"><i class="fas fa-calendar-check"></i> Jadwal Follow Up</a>
                <a href="{{ route('doctor.consultations') }}"><i class="fas fa-comments"></i> Konsultasi</a>
            @elseif(auth()->user()->role === 'pasien')
                <a href="{{ route('patient.dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="{{ route('patient.profile') }}"><i class="fas fa-user"></i> Profil</a>
                <a href="{{ route('patient.monitoring') }}"><i class="fas fa-notes-medical"></i> Monitoring Kehamilan</a>
                <a href="{{ route('patient.consultations') }}"><i class="fas fa-comments"></i> Konsultasi</a>
                <a href="{{ route('patient.follow_ups') }}"><i class="fas fa-calendar-check"></i> Jadwal Follow Up</a>
            @endif
        </div>

        <!-- Main Content -->
        <div class="flex-grow-1">
            <nav class="navbar navbar-expand-lg navbar-light px-4">
                <div class="container-fluid">
                    <span class="navbar-brand mb-0 h1">Sabang MomCare</span>
                    <div class="d-flex align-items-center">
                        <span class="me-3">Halo, {{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</button>
                        </form>
                    </div>
                </div>
            </nav>

            <div class="content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
    @else
        @yield('content')
    @endauth

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
