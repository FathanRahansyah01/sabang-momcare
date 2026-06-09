@extends('layouts.app')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <h2>Detail Pasien: {{ $patient->name }}</h2>
    <a href="{{ route('doctor.patients') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">Riwayat Monitoring Kehamilan</div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Tgl Pemeriksaan</th>
                    <th>Usia Kandungan (Minggu)</th>
                    <th>Berat Badan (Kg)</th>
                    <th>Tekanan Darah</th>
                    <th>Keluhan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($monitoringRecords as $r)
                <tr>
                    <td>{{ $r->examination_date }}</td>
                    <td>{{ $r->pregnancy_age }}</td>
                    <td>{{ $r->weight }}</td>
                    <td>{{ $r->blood_pressure }}</td>
                    <td>{{ $r->complaints ?? 'Tidak ada keluhan' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada data monitoring untuk pasien ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
