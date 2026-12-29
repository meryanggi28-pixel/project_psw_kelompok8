@extends('layouts.guest')

@section('content')
<!-- HERO SECTION DENGAN GRADIENT & FOTO SEKOLAH -->
<div class="position-relative overflow-hidden p-3 p-md-5 mb-5 text-center text-white shadow-lg" 
     style="background-image: linear-gradient(45deg, rgba(13,110,253,0.35), rgba(0,198,255,0.35)), url('/images/1771782.jpg'); background-size: cover; background-position: center; min-height: 91vh;">
    <div class="col-md-8 p-lg-5 mx-auto my-5">
        <h1 class="display-3 fw-bold mb-3">Selamat Datang di <br> Portal SMA Bintang Timur</h1>
        <p class="lead fw-normal mb-4 opacity-75">Membentuk Generasi Unggul dalam IPTEKS Berlandaskan Iman, Budaya, dan Kasih Persaudaraan.</p>
        <!-- FIX LINK: Mengarah ke section berita di bawah -->
        <a class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary shadow" href="#berita-section">
            <i class="bi bi-newspaper me-2"></i> Lihat Berita Utama
        </a>
    </div>
    <!-- Dekorasi Lingkaran -->
    <div class="product-device shadow-sm d-none d-md-block"></div>
    <div class="product-device product-device-2 shadow-sm d-none d-md-block"></div>
</div>

<div class="row g-5">
    <!-- KOLOM KIRI: DAFTAR BERITA -->
    <div class="col-lg-8" id="berita-section">
        <div class="d-flex align-items-center mb-4">
            <div class="bg-primary p-2 rounded-3 me-3 text-white">
                <i class="bi bi-collection-play-fill fs-4"></i>
            </div>
            <h3 class="fw-bold m-0 text-dark">Berita & Kegiatan Terbaru</h3>
        </div>

        <div class="row">
            @forelse($beritas as $b)
                <div class="col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm hover-card" style="border-radius: 20px; transition: 0.3s;">
                        <div class="position-relative">
                            <img src="{{ asset('images/'.$b->gambar) }}" class="card-img-top" style="height: 220px; object-fit: cover; border-radius: 20px 20px 0 0;">
                            <span class="position-absolute bottom-0 start-0 m-3 badge bg-primary">Berita Terbaru</span>
                        </div>
                        <div class="card-body p-4">
                            <small class="text-muted d-block mb-2"><i class="bi bi-calendar3"></i> {{ $b->created_at->format('d M Y') }}</small>
                            <h5 class="card-title fw-bold text-dark">{{ Str::limit($b->judul, 50) }}</h5>
                            <p class="card-text text-muted small mb-4">{{ Str::limit($b->isi, 90) }}</p>
                            <a href="{{ route('berita.show', $b->id) }}" class="btn btn-outline-primary w-100 rounded-pill fw-bold">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm p-5 text-center" style="border-radius: 20px;">
                        <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mx-auto mb-3 opacity-25">
                        <p class="text-muted">Belum ada berita yang diterbitkan saat ini.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- KOLOM KANAN: SIDEBAR PENGUMUMAN & LINKS -->
    <div class="col-lg-4">
        <!-- PENGUMUMAN -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 20px; overflow: hidden;">
            <div class="card-header bg-dark text-white p-4 border-0">
                <h5 class="fw-bold m-0"><i class="bi bi-megaphone-fill text-warning me-2"></i> Pengumuman</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($pengumumans as $p)
                        <a href="{{ route('pengumuman.show', $p->id) }}" class="list-group-item list-group-item-action p-4 border-0 border-bottom">
                            <h6 class="fw-bold mb-1 text-dark">{{ $p->judul }}</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">{{ $p->created_at->format('d M Y') }}</small>
                                <span class="text-primary small fw-bold">Detail <i class="bi bi-chevron-right"></i></span>
                            </div>
                        </a>
                    @empty
                        <div class="p-4 text-center text-muted small">Tidak ada pengumuman terbaru.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- LINK CEPAT -->
        <div class="card border-0 shadow-sm bg-white p-4" style="border-radius: 20px;">
            <h5 class="fw-bold mb-4 text-dark"><i class="bi bi-link-45deg text-primary"></i> Akses Cepat</h5>
            <div class="d-grid gap-3">
                <a href="{{ route('profil.index') }}" class="btn btn-light text-start p-3 border-0 shadow-none rounded-4">
                    <i class="bi bi-info-circle-fill text-primary me-2"></i> Profil Sekolah
                </a>
                <a href="{{ route('galeri.index') }}" class="btn btn-light text-start p-3 border-0 shadow-none rounded-4">
                    <i class="bi bi-images text-success me-2"></i> Galeri Kegiatan
                </a>
                <a href="{{ route('kontak.index') }}" class="btn btn-light text-start p-3 border-0 shadow-none rounded-4">
                    <i class="bi bi-telephone-fill text-danger me-2"></i> Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-card:hover { transform: translateY(-10px); box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important; }
    html { scroll-behavior: smooth; }
    .product-device {
        position: absolute; width: 300px; height: 300px; background: rgba(255,255,255,0.1);
        border-radius: 50%; top: -100px; right: -50px;
    }
    .product-device-2 { top: 200px; left: -100px; width: 200px; height: 200px; }
</style>
@endsection