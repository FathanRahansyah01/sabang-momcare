@extends('layouts.app')

@section('content')
<h2 class="mb-4">Dashboard Admin</h2>
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Total User</h6>
                        <h2 class="mb-0">{{ $totalUsers }}</h2>
                    </div>
                    <i class="fas fa-users fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Total Pasien</h6>
                        <h2 class="mb-0">{{ $totalPasien }}</h2>
                    </div>
                    <i class="fas fa-female fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Total Dokter</h6>
                        <h2 class="mb-0">{{ $totalDokter }}</h2>
                    </div>
                    <i class="fas fa-user-md fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Total Monitoring</h6>
                        <h2 class="mb-0">{{ $totalMonitoring }}</h2>
                    </div>
                    <i class="fas fa-file-medical-alt fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
