@extends('layouts.app')

@section('content')
<h2 class="mb-4">Semua Konsultasi</h2>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered">
            <thead class="table-info">
                <tr>
                    <th>Tanggal</th>
                    <th>Pasien</th>
                    <th>Dokter/Bidan</th>
                    <th>Pesan (Keluhan)</th>
                    <th>Balasan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($consultations as $c)
                <tr>
                    <td>{{ $c->created_at->format('d M Y H:i') }}</td>
                    <td>{{ $c->patient->name ?? '-' }}</td>
                    <td>{{ $c->doctor->name ?? 'Belum Ditangani' }}</td>
                    <td>{{ $c->message }}</td>
                    <td>{{ $c->reply ?? '-' }}</td>
                    <td>
                        @if($c->status == 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @else
                            <span class="badge bg-success">Selesai</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
