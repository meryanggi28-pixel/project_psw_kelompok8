@extends('layouts.guest_sidebar')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Halo, {{ Auth::user()->name }}! 👋</h2>
            <p class="text-muted text-capitalize">Selamat datang di Portal Siswa & Tamu SMA Bintang Timur 1 Balige.</p>
        </div>
        <div class="text-end d-none d-md-block">
            <h5 class="fw-bold mb-0">{{ now()->format('d F Y') }}</h5>
            <span class="badge bg-primary">Sesi: {{ auth()->user()->role }}</span>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-3 bg-primary text-white" style="border-radius: 15px;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-newspaper fs-1 me-3"></i>
                    <div>
                        <small class="d-block opacity-75">Total Berita</small>
                        <h4 class="fw-bold mb-0">{{ $totalBerita }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-3 bg-success text-white" style="border-radius: 15px;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-megaphone fs-1 me-3"></i>
                    <div>
                        <small class="d-block opacity-75">Pengumuman</small>
                        <h4 class="fw-bold mb-0">{{ $totalPengumuman }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-3 bg-info text-white" style="border-radius: 15px;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-person-check fs-1 me-3"></i>
                    <div>
                        <small class="d-block opacity-75">Status Akun</small>
                        <h4 class="fw-bold mb-0">Terverifikasi</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 15px;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0"><i class="bi bi-star-fill text-warning me-2"></i> Berita Utama Terbaru</h5>
                    <a href="{{ route('berita.index') }}" class="btn btn-sm btn-link text-decoration-none">Lihat Semua</a>
                </div>
                
                <div class="row">
                    @forelse($beritas as $b)
                    <div class="col-md-12 mb-3">
                        <div class="card border shadow-none hover-shadow transition-all" style="border-radius: 12px;">
                            <div class="row g-0 align-items-center">
                                <div class="col-3 col-md-2">
                                    <img src="{{ asset('images/'.$b->gambar) }}" class="img-fluid rounded-start" style="height: 80px; width: 100%; object-fit: cover;">
                                </div>
                                <div class="col-9 col-md-10">
                                    <div class="card-body py-2 px-3">
                                        <h6 class="fw-bold mb-1 text-dark">{{ Str::limit($b->judul, 70) }}</h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted"><i class="bi bi-clock me-1"></i> {{ $b->created_at->diffForHumans() }}</small>
                                            <a href="{{ route('berita.show', $b->id) }}" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 11px;">Baca</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <p class="text-muted small">Belum ada berita terbaru.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold m-0 text-danger"><i class="bi bi-bell-fill me-2"></i> Pengumuman</h5>
                </div>
                <div class="card-body px-4">
                    <div class="list-group list-group-flush">
                        @forelse($pengumumans as $p)
                        <div class="list-group-item px-0 border-bottom">
                            <h6 class="fw-bold mb-1 small text-dark">{{ Str::limit($p->judul, 45) }}</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted" style="font-size: 10px;">{{ $p->created_at->format('d M Y') }}</small>
                                <a href="{{ route('pengumuman.show', $p->id) }}" class="text-decoration-none small" style="font-size: 10px;">Detail</a>
                            </div>
                        </div>
                        @empty
                        <p class="text-muted small text-center py-3">Tidak ada pengumuman.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm bg-dark text-white p-4" style="border-radius: 15px;">
                <h5 class="fw-bold mb-2">Bantuan Portal</h5>
                <p class="small opacity-75">Mengalami kendala saat mengakses informasi? Silakan hubungi bagian IT atau Tata Usaha Sekolah.</p>
                <hr class="border-secondary">
                <a href="#" class="btn btn-outline-light btn-sm w-100 rounded-pill">Hubungi Dukungan</a>
            </div>
        </div>
    </div>
</div>

<style>
    .transition-all { transition: all 0.3s ease; }
    .hover-shadow:hover { background-color: #f8f9fa; transform: translateX(5px); box-shadow: 0 4px 10px rgba(0,0,0,0.05) !important; }
</style>
@endsection