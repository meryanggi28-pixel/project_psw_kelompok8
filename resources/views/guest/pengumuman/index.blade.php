@extends('layouts.guest')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">📢 Semua Pengumuman</h2>
    <div class="row">
        @forelse($pengumumans as $p)
        <div class="col-md-12 mb-3">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold text-dark mb-1">{{ $p->judul }}</h5>
                        <p class="text-muted small mb-0">{{ Str::limit($p->deskripsi, 150) }}</p>
                    </div>
                    <a href="{{ route('pengumuman.show', $p->id) }}" class="btn btn-primary rounded-pill px-4">Lihat Detail</a>
                </div>
            </div>
        </div>
        @empty
        <p class="text-center text-muted">Belum ada pengumuman saat ini.</p>
        @endforelse
    </div>
</div>
@endsection
