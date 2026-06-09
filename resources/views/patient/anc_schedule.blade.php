@extends('layouts.app')

@section('content')
<h2 class="mb-4">Jadwal Antenatal Care (ANC)</h2>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Tanggal Jadwal</th>
                    <th>Catatan dari Bidan/Dokter</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $index => $s)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($s->schedule_date)->format('d M Y') }}</td>
                    <td>{{ $s->notes ?? '-' }}</td>
                    <td>
                        @if(\Carbon\Carbon::parse($s->schedule_date)->isPast())
                            <span class="badge bg-secondary">Telah Berlalu</span>
                        @else
                            <span class="badge bg-success">Mendatang</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Belum ada jadwal ANC yang dibuat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
