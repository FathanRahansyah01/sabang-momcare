@extends('layouts.app')

@section('content')
<h2 class="mb-4">Dashboard Pasien</h2>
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
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-calendar-check text-warning"></i> Jadwal ANC Mendatang</h5>
            </div>
            <div class="card-body">
                @if($ancSchedules->count() > 0)
                    <ul class="list-group list-group-flush">
                        @foreach($ancSchedules as $schedule)
                            @if(\Carbon\Carbon::parse($schedule->schedule_date)->isFuture())
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>
                                        <strong>{{ \Carbon\Carbon::parse($schedule->schedule_date)->format('d F Y') }}</strong><br>
                                        <small class="text-muted">{{ $schedule->notes }}</small>
                                    </span>
                                    <span class="badge bg-primary rounded-pill">Mendatang</span>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">Belum ada jadwal ANC mendatang.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
