@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Plotting Dokter Penanggung Jawab Pasien</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAssignmentModal"><i class="fas fa-plus"></i> Tambah Plotting Baru</button>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Nama Pasien</th>
                    <th>Dokter Penanggung Jawab</th>
                    <th>Tanggal Diplot</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($assignments as $assignment)
                <tr>
                    <td>{{ $assignment->patient->name ?? 'Pasien Tidak Ditemukan' }}</td>
                    <td>{{ $assignment->doctor->name ?? 'Dokter Tidak Ditemukan' }}</td>
                    <td>{{ \Carbon\Carbon::parse($assignment->assigned_at)->format('d M Y H:i') }}</td>
                    <td>
                        <form action="{{ route('admin.assignments.delete', $assignment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus plotting ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Add Assignment Modal -->
<div class="modal fade" id="addAssignmentModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.assignments.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Plotting</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Pilih Pasien</label>
                        <select name="patient_id" class="form-select" required>
                            <option value="">Pilih Pasien...</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Pilih Dokter Penanggung Jawab</label>
                        <select name="doctor_id" class="form-select" required>
                            <option value="">Pilih Dokter...</option>
                            @foreach($doctors as $doctor)
                                <option value="{{ $doctor->id }}">{{ $doctor->name }} ({{ $doctor->email }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Plotting</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
