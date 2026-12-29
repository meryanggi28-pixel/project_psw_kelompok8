@extends('layouts.guest')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="mb-4">
                <a href="{{ route('landing') }}" class="text-decoration-none fw-bold text-primary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>

            <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: 30px;">
                <img src="{{ asset('images/'.$berita->gambar) }}" class="img-fluid w-100" style="max-height: 500px; object-fit: cover;">
                
                <div class="card-body p-lg-5">
                    <div class="mb-4">
                        <span class="badge bg-primary rounded-pill px-3 py-2 mb-3">Berita Terkini</span>
                        <h1 class="fw-bold text-dark display-5">{{ $berita->judul }}</h1>
                        <p class="text-muted">
                            <i class="bi bi-calendar3 me-2"></i> {{ $berita->created_at->format('d M Y') }} 
                            <span class="mx-2">|</span> 
                            <i class="bi bi-person-circle me-2"></i> Admin Sekolah
                        </p>
                    </div>
                    
                    <hr class="my-4 opacity-25">

                    <div class="isi-berita" style="line-height: 2; font-size: 1.2rem; color: #444; text-align: justify;">
                        {!! nl2br(e($berita->isi)) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f0f2f5; }
    .isi-berita { font-family: 'Georgia', serif; }
</style>
@endsection