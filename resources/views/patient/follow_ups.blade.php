@extends('layouts.app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Detail Jadwal Follow Up</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-calendar-alt"></i> Jadwal Saya</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Dokter</th>
                        <th>Catatan Dokter</th>
                        <th>Status Saat Ini</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $s)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($s->follow_up_date)->format('d M Y') }}</td>
                        <td>{{ $s->doctor->name ?? '-' }}</td>
                        <td>{{ $s->notes ?? '-' }}</td>
                        <td>
                            @if($s->status == 'Scheduled')
                                <span class="badge bg-secondary">Baru Dibuat</span>
                            @elseif($s->status == 'Viewed')
                                <span class="badge bg-info">Telah Dilihat</span>
                            @elseif($s->status == 'Confirmed')
                                <span class="badge bg-primary">Telah Dikonfirmasi</span>
                            @elseif($s->status == 'Completed')
                                <span class="badge bg-success">Selesai</span>
                            @elseif($s->status == 'Cancelled')
                                <span class="badge bg-danger">Dibatalkan</span>
                            @endif
                        </td>
                        <td>
                            @if(in_array($s->status, ['Scheduled', 'Viewed']))
                                <form action="{{ route('patient.follow_ups.confirm', $s->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin bisa hadir dan mengonfirmasi jadwal ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-check"></i> Konfirmasi Kehadiran</button>
                                </form>
                            @else
                                <span class="text-muted"><i class="fas fa-ban"></i> -</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada jadwal follow up.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
