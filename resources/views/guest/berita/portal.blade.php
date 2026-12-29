@extends('layouts.guest_sidebar')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold text-dark">Berita & Kegiatan Sekolah</h2>
            <p class="text-muted">Informasi terbaru seputar lingkungan SMA BTB.</p>
        </div>
    </div>

    <div class="row">
        @forelse($beritas as $b)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="position-relative">
                    <img src="{{ asset('images/'.$b->gambar) }}" class="card-img-top" style="height: 220px; object-fit: cover; border-radius: 15px 15px 0 0;">
                    <span class="position-absolute top-0 end-0 m-3 badge bg-primary">Berita</span>
                </div>
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-2">{{ $b->judul }}</h5>
                    <p class="text-muted small mb-4">{{ Str::limit($b->isi, 90) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-secondary"><i class="bi bi-calendar3"></i> {{ $b->created_at->format('d M Y') }}</small>
                        <a href="{{ route('berita.show', $b->id) }}" class="btn btn-sm btn-outline-primary fw-bold rounded-pill px-3">Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="100" class="mb-3 opacity-50">
            <h5 class="text-muted">Belum ada berita yang tersedia.</h5>
        </div>
        @endforelse
    </div>
</div>
@endsection