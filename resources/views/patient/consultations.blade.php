@extends('layouts.app')

@section('content')
<h2 class="mb-4">Konsultasi dengan Dokter/Bidan</h2>

<div class="row">
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Kirim Pertanyaan Baru</div>
            <div class="card-body">
                <form action="{{ route('patient.consultations.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Pilih Dokter / Bidan</label>
                        <select name="doctor_id" class="form-select" required>
                            <option value="">Pilih Dokter...</option>
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Pesan/Keluhan Anda</label>
                        <textarea name="message" class="form-control" rows="5" required placeholder="Tuliskan keluhan atau pertanyaan Anda disini..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-paper-plane"></i> Kirim</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white">Riwayat Konsultasi</div>
            <div class="card-body">
                @forelse($consultations as $c)
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <strong class="text-primary"><i class="fas fa-user"></i> Anda</strong>
                            <small class="text-muted">{{ $c->created_at->format('d M Y H:i') }}</small>
                        </div>
                        <p class="mb-3">{{ $c->message }}</p>
                        
                        <div class="bg-light p-3 rounded border-start border-success border-4">
                            <div class="d-flex justify-content-between mb-1">
                                <strong class="text-success"><i class="fas fa-user-md"></i> Dokter / Bidan ({{ $c->doctor->name ?? 'Belum ditanggapi' }})</strong>
                                @if($c->status == 'pending')
                                    <span class="badge bg-warning">Menunggu Balasan</span>
                                @else
                                    <span class="badge bg-success">Dibalas</span>
                                @endif
                            </div>
                            <p class="mb-0 mt-2">{{ $c->reply ?? 'Dokter belum membalas pesan Anda. Mohon tunggu...' }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-muted">Belum ada riwayat konsultasi.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
