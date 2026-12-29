@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <a href="{{ route('berita.index') }}" class="btn btn-light rounded-pill mb-4 shadow-sm">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar
            </a>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(15px);">
                @if($berita->gambar)
                    <img src="{{ asset('images/'.$berita->gambar) }}" class="img-fluid w-100" style="max-height: 500px; object-fit: cover;">
                @endif
                
                <div class="card-body p-5">
                    <div class="mb-3">
                        <span class="badge bg-primary px-3 py-2 rounded-pill mb-2">Informasi Sekolah</span>
                        <h1 class="fw-bold text-dark display-5">{{ $berita->judul }}</h1>
                        <p class="text-muted small">
                            <i class="bi bi-calendar3 me-1"></i> Diterbitkan pada: {{ $berita->created_at->format('d F Y') }}
                        </p>
                    </div>

                    <hr class="my-4 opacity-25">

                    <div class="lh-lg text-secondary" style="font-size: 1.1rem; text-align: justify;">
                        {!! nl2br(e($berita->isi)) !!}
                    </div>
                </div>

                <div class="card-footer bg-white border-0 p-4 text-center">
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('admin.berita.edit', $berita->id) }}" class="btn btn-warning px-4 rounded-pill fw-bold text-white">Edit Berita</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection