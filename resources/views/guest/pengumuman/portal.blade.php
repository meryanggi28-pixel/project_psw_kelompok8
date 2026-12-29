@extends('layouts.guest_sidebar')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h2 class="fw-bold text-dark">Pusat Pengumuman</h2>
        <p class="text-muted">Unduh dokumen resmi dan informasi penting SMA BTB.</p>
    </div>

    <div class="row">
        @forelse($pengumumans as $p)
        <div class="col-md-12 mb-3">
            <div class="card border-0 shadow-sm p-3 hover-lift" style="border-radius: 15px; border-left: 5px solid #0d6efd !important;">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="bg-light p-3 rounded-3 me-4 text-primary">
                            <i class="bi bi-file-earmark-pdf-fill fs-2"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">{{ $p->judul }}</h5>
                            <p class="text-muted small mb-0">{{ Str::limit($p->deskripsi, 100) }}</p>
                            <small class="text-primary fw-bold" style="font-size: 11px;">
                                <i class="bi bi-calendar-event"></i> {{ $p->created_at->format('d M Y') }}
                            </small>
                        </div>
                    </div>
                    <div>
                        <a href="{{ asset('uploads/pengumuman/'.$p->file_path) }}" download class="btn btn-primary rounded-pill px-4 shadow-sm">
                            <i class="bi bi-download"></i> Unduh
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-megaphone fs-1 text-muted opacity-25"></i>
            <p class="text-muted mt-2">Belum ada pengumuman resmi saat ini.</p>
        </div>
        @endforelse
    </div>
</div>

<style>
    .hover-lift { transition: all 0.3s ease; }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important; }
</style>
@endsection