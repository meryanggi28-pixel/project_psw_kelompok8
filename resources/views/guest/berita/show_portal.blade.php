@extends('layouts.guest_sidebar')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('berita.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Berita
        </a>
    </div>

    <div class="card shadow-sm border-0 p-4" style="border-radius: 20px;">
        <div class="text-center mb-4">
            <img src="{{ asset('images/'.$berita->gambar) }}" class="img-fluid rounded shadow-sm" style="max-height: 500px; width: 100%; object-fit: cover; border-radius: 15px;">
        </div>

        <h1 class="fw-bold text-dark mb-2">{{ $berita->judul }}</h1>
        <div class="d-flex align-items-center text-muted mb-4 small">
            <span class="me-3"><i class="bi bi-calendar3 me-1"></i> {{ $berita->created_at->format('d M Y') }}</span>
        </div>

        <hr class="mb-4">

        <div class="isi-berita" style="line-height: 1.8; color: #444; font-size: 1.1rem; text-align: justify;">
            {!! nl2br(e($berita->isi)) !!}
        </div>
    </div>
</div>
@endsection