@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Monitoring Kehamilan</h2>
    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#addMonitoringModal"><i class="fas fa-plus"></i> Input Data Baru</button>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-danger text-white">
                <tr>
                    <th>Tanggal Pemeriksaan</th>
                    <th>Usia Kandungan (Mg)</th>
                    <th>Berat Badan (Kg)</th>
                    <th>Tekanan Darah</th>
                    <th>Keluhan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $r)
                <tr>
                    <td>{{ $r->examination_date }}</td>
                    <td>{{ $r->pregnancy_age }}</td>
                    <td>{{ $r->weight }}</td>
                    <td>{{ $r->blood_pressure }}</td>
                    <td>{{ $r->complaints ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada data monitoring.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Input -->
<div class="modal fade" id="addMonitoringModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('patient.monitoring.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Input Data Monitoring</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Tanggal Pemeriksaan</label>
                        <input type="date" name="examination_date" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label>Usia Kehamilan (Minggu)</label>
                        <input type="number" name="pregnancy_age" class="form-control" required min="1" max="42">
                    </div>
                    <div class="mb-3">
                        <label>Berat Badan (Kg)</label>
                        <input type="number" step="0.1" name="weight" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Tekanan Darah (cth: 120/80)</label>
                        <input type="text" name="blood_pressure" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Keluhan (Opsional)</label>
                        <textarea name="complaints" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-danger">Simpan Data</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
