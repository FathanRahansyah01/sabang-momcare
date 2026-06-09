@extends('layouts.app')

@section('content')
<h2 class="mb-4">Semua Data Monitoring</h2>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>Tgl Pemeriksaan</th>
                    <th>Nama Pasien</th>
                    <th>Usia Kandungan (Mg)</th>
                    <th>Berat Badan (Kg)</th>
                    <th>Tekanan Darah</th>
                    <th>Keluhan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($records as $r)
                <tr>
                    <td>{{ $r->examination_date }}</td>
                    <td>{{ $r->user->name }}</td>
                    <td>{{ $r->pregnancy_age }}</td>
                    <td>{{ $r->weight }}</td>
                    <td>{{ $r->blood_pressure }}</td>
                    <td>{{ $r->complaints ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
