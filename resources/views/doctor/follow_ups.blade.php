@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manajemen Jadwal Follow Up</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFollowUpModal"><i class="fas fa-plus"></i> Tambah Jadwal Baru</button>
</div>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th>Tanggal Follow Up</th>
                    <th>Nama Pasien</th>
                    <th>Catatan Medis / Arahan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $s)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($s->follow_up_date)->format('d M Y') }}</td>
                    <td>{{ $s->patient->name ?? '-' }}</td>
                    <td>{{ $s->notes ?? '-' }}</td>
                    <td>
                        @if($s->status == 'Scheduled')
                            <span class="badge bg-secondary">Baru Dibuat</span>
                        @elseif($s->status == 'Viewed')
                            <span class="badge bg-info">Telah Dilihat Pasien</span>
                        @elseif($s->status == 'Confirmed')
                            <span class="badge bg-primary">Dikonfirmasi Pasien</span>
                        @elseif($s->status == 'Completed')
                            <span class="badge bg-success">Selesai</span>
                        @elseif($s->status == 'Cancelled')
                            <span class="badge bg-danger">Dibatalkan</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <!-- Quick action to Complete -->
                            @if(in_array($s->status, ['Scheduled', 'Viewed', 'Confirmed']))
                            <form action="{{ route('doctor.follow_ups.update', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tandai jadwal ini sebagai Selesai?')">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="follow_up_date" value="{{ $s->follow_up_date }}">
                                <input type="hidden" name="status" value="Completed">
                                <button class="btn btn-sm btn-success me-1"><i class="fas fa-check-circle"></i> Selesai</button>
                            </form>
                            <!-- Quick action to Cancel -->
                            <form action="{{ route('doctor.follow_ups.update', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Batalkan jadwal ini?')">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="follow_up_date" value="{{ $s->follow_up_date }}">
                                <input type="hidden" name="status" value="Cancelled">
                                <button class="btn btn-sm btn-danger me-1"><i class="fas fa-times-circle"></i> Batalkan</button>
                            </form>
                            @endif
                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editFollowUpModal{{ $s->id }}"><i class="fas fa-edit"></i> Edit</button>
                        </div>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="editFollowUpModal{{ $s->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('doctor.follow_ups.update', $s->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-content">
                                <div class="modal-header bg-success text-white">
                                    <h5 class="modal-title">Edit Jadwal Follow Up</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label>Pasien</label>
                                        <input type="text" class="form-control" value="{{ $s->patient->name ?? '-' }}" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label>Tanggal Follow Up</label>
                                        <input type="date" name="follow_up_date" class="form-control" value="{{ $s->follow_up_date }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Catatan (Opsional)</label>
                                        <textarea name="notes" class="form-control" rows="3">{{ $s->notes }}</textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label>Status</label>
                                        <select name="status" class="form-select" required>
                                            <option value="Scheduled" {{ $s->status == 'Scheduled' ? 'selected' : '' }}>Baru Dibuat</option>
                                            <option value="Viewed" {{ $s->status == 'Viewed' ? 'selected' : '' }}>Telah Dilihat Pasien</option>
                                            <option value="Confirmed" {{ $s->status == 'Confirmed' ? 'selected' : '' }}>Dikonfirmasi Pasien</option>
                                            <option value="Completed" {{ $s->status == 'Completed' ? 'selected' : '' }}>Selesai</option>
                                            <option value="Cancelled" {{ $s->status == 'Cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn btn-success">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada jadwal follow up.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addFollowUpModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('doctor.follow_ups.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Tambah Jadwal Follow Up</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Pilih Pasien</label>
                        <select name="patient_id" class="form-select" required>
                            <option value="">Pilih Pasien...</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Tanggal Follow Up</label>
                        <input type="date" name="follow_up_date" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Catatan / Arahan</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
