@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success bg-opacity-10 p-3 rounded-circle text-success">
                        <i class="bi bi-check2-circle fs-3"></i>
                    </div>
                    <div class="ms-3">
                        <h5 class="fw-bold mb-0">Selamat Datang kembali, {{ Auth::user()->name }}!</h5>
                        <p class="text-muted small mb-0">Sistem informasi sekolah siap digunakan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-body p-4 bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase small fw-bold opacity-75 mb-1">Total Berita</p>
                            <h2 class="fw-bold mb-0">{{ $totalBerita }}</h2>
                        </div>
                        <i class="bi bi-newspaper fs-1 opacity-50"></i>
                    </div>
                    <a href="{{ route('berita.index') }}" class="text-white text-decoration-none small mt-3 d-block">
                        Lihat Semua <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-body p-4 bg-success text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase small fw-bold opacity-75 mb-1">Pengumuman Aktif</p>
                            <h2 class="fw-bold mb-0">{{ $totalPengumuman }}</h2>
                        </div>
                        <i class="bi bi-megaphone fs-1 opacity-50"></i>
                    </div>
                    <a href="{{ route('pengumuman.index') }}" class="text-white text-decoration-none small mt-3 d-block">
                        Lihat Semua <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-body p-4 bg-info text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase small fw-bold opacity-75 mb-1">Galeri Foto</p>
                            <h2 class="fw-bold mb-0">0</h2>
                        </div>
                        <i class="bi bi-images fs-1 opacity-50"></i>
                    </div>
                    <a href="#" class="text-white text-decoration-none small mt-3 d-block">
                        Kelola Galeri <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark">Berita Terbaru</h5>
                    <a href="{{ route('berita.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-plus-lg"></i> Tambah Berita
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4 text-muted small fw-bold border-0">JUDUL</th>
                                    <th class="text-muted small fw-bold border-0">TANGGAL</th>
                                    <th class="text-end px-4 text-muted small fw-bold border-0">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($beritaTerbaru as $b)
                                <tr>
                                    <td class="px-4 fw-bold text-dark small">{{ $b->judul }}</td>
                                    <td class="text-muted small">{{ $b->created_at->format('d M Y') }}</td>
                                    <td class="text-end px-4">
                                        <a href="{{ route('berita.show', $b->id) }}" class="btn btn-sm btn-light border rounded-pill">Detail</a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center p-4 text-muted small">Belum ada berita yang dibuat.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 bg-dark text-white">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Aksi Cepat</h5>
                    <div class="d-grid gap-2">
                        <a href="{{ route('berita.create') }}" class="btn btn-outline-light text-start border-secondary py-2">
                            <i class="bi bi-pencil-square me-2 text-primary"></i> Posting Berita Baru
                        </a>
                        <a href="{{ route('pengumuman.create') }}" class="btn btn-outline-light text-start border-secondary py-2">
                            <i class="bi bi-file-earmark-arrow-up me-2 text-success"></i> Upload Pengumuman
                        </a>
                        <a href="#" class="btn btn-outline-light text-start border-secondary py-2">
                            <i class="bi bi-person-badge me-2 text-info"></i> Edit Profil Sekolah
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection