@extends('layouts.app')

@section('content')
<h2 class="mb-4">Konsultasi Pasien</h2>

<div class="card">
    <div class="card-body">
        @forelse($consultations as $c)
        <div class="border rounded p-3 mb-3">
            <div class="d-flex justify-content-between mb-2">
                <strong><i class="fas fa-user-circle text-primary"></i> {{ $c->patient->name ?? 'Anonim' }}</strong>
                <small class="text-muted">{{ $c->created_at->format('d M Y H:i') }}</small>
            </div>
            <p class="mb-2">{{ $c->message }}</p>
            
            <hr>
            
            @if($c->status == 'replied')
                <div class="bg-light p-2 rounded">
                    <strong><i class="fas fa-user-md text-success"></i> Balasan Anda ({{ $c->doctor->name ?? '' }}):</strong>
                    <p class="mb-0 mt-1">{{ $c->reply }}</p>
                </div>
            @else
                <form action="{{ route('doctor.consultations.reply', $c->id) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <textarea name="reply" rows="3" class="form-control" placeholder="Tulis balasan Anda disini..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-paper-plane"></i> Kirim Balasan</button>
                </form>
            @endif
        </div>
        @empty
            <p class="text-center text-muted py-4">Belum ada pertanyaan konsultasi masuk.</p>
        @endforelse
    </div>
</div>
@endsection
