@extends('layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard Pasien</h1>
</div>

@if(count($notifications) > 0)
    <div class="mb-4">
        @foreach($notifications as $notif)
            <div class="alert alert-{{ $notif['type'] }} alert-dismissible fade show" role="alert">
                <i class="fas fa-bell me-2"></i> {{ $notif['message'] }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endforeach
    </div>
@endif

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-danger text-white h-100">
            <div class="card-body">
                <h6 class="text-uppercase mb-1">Usia Kehamilan</h6>
                <h3 class="mb-0">{{ $lastMonitoring ? $lastMonitoring->pregnancy_age . ' Minggu' : '-' }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <h6 class="text-uppercase mb-1">Berat Badan Terakhir</h6>
                <h3 class="mb-0">{{ $lastMonitoring ? $lastMonitoring->weight . ' Kg' : '-' }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <h6 class="text-uppercase mb-1">Tekanan Darah Terakhir</h6>
                <h3 class="mb-0">{{ $lastMonitoring ? $lastMonitoring->blood_pressure : '-' }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <h6 class="text-uppercase mb-1">Total Konsultasi</h6>
                <h3 class="mb-0">{{ $totalKonsultasi }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-user-md text-primary"></i> Dokter Penanggung Jawab</h5>
            </div>
            <div class="card-body">
                @if($assignedDoctors->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($assignedDoctors as $doc)
                            <div class="list-group-item px-0">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $doc->name }}</h6>
                                </div>
                                <p class="mb-1 text-muted small"><i class="fas fa-envelope"></i> {{ $doc->email }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">Belum ada dokter penanggung jawab yang diplot untuk Anda.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-calendar-check text-warning"></i> Jadwal Follow Up Berikutnya</h5>
            </div>
            <div class="card-body">
                @if($followUps->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($followUps as $schedule)
                            @if(\Carbon\Carbon::parse($schedule->follow_up_date)->isFuture() && $schedule->status == 'Scheduled')
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>
                                        <strong>{{ \Carbon\Carbon::parse($schedule->follow_up_date)->format('d F Y') }}</strong><br>
                                        <small class="text-muted">Dr. {{ $schedule->doctor->name ?? '-' }} | {{ $schedule->notes }}</small>
                                    </span>
                                    <span class="badge bg-primary rounded-pill">Mendatang</span>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">Belum ada jadwal Follow Up mendatang.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
