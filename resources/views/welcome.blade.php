@extends('layouts.guest')

@section('content')
<div class="row">
    <!-- KOLOM KIRI: Konten Utama -->
    <div class="col-md-8">
        <!-- Hero Section / Banner -->
        <div class="p-5 mb-4 bg-light rounded-3 shadow-sm border">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold text-primary">Selamat Datang di Web Sekolah</h1>
                <p class="col-md-8 fs-4 text-muted">Dapatkan informasi terbaru mengenai kegiatan, berita, dan pengumuman resmi sekolah kami di sini.</p>
                <button class="btn btn-primary btn-lg" type="button">Profil Sekolah</button>
            </div>
        </div>

        <h3 class="fw-bold mb-3"><i class="bi bi-newspaper"></i> Berita Utama</h3>
        <hr>
        <div class="row">
            @foreach($berita as $b)
            <div class="col-md-6 mb-3">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="{{ asset('images/'.$b->gambar) }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $b->judul }}</h6>
                        <p class="small text-muted">{{ Str::limit($b->isi, 70) }}</p>
                        <a href="{{ route('berita.show', $b->id) }}" class="btn btn-sm btn-outline-primary">Selengkapnya</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- KOLOM KANAN: Sidebar -->
    <div class="col-md-4">
        <!-- Widget Pengumuman -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-megaphone"></i> Pengumuman Terbaru
            </div>
            <ul class="list-group list-group-flush">
                @forelse($pengumuman as $p)
                <li class="list-group-item">
                    <a href="#" class="text-decoration-none text-dark small fw-bold">{{ $p->judul }}</a>
                    <br><span class="text-muted" style="font-size: 11px;">{{ $p->created_at->format('d M Y') }}</span>
                </li>
                @empty
                <li class="list-group-item text-muted small">Belum ada pengumuman.</li>
                @endforelse
            </ul>
            <div class="card-footer text-center">
                <a href="#" class="small text-decoration-none">Lihat Semua</a>
            </div>
        </div>

        <!-- Widget Link Cepat -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="bi bi-link-45deg"></i> Link Terkait
            </div>
            <div class="list-group list-group-flush">
                <a href="{{ route('berita.index') }}" class="list-group-item list-group-item-action small">Semua Berita</a>
                <a href="#" class="list-group-item list-group-item-action small">Galeri Foto</a>
                <a href="#" class="list-group-item list-group-item-action small">Kontak Kami</a>
            </div>
        </div>
    </div>
</div>
@endsection