@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold text-dark">Dashboard Ringkasan</h2>
            <p class="text-muted">Selamat datang kembali di panel kendali SMA BTB.</p>
        </div>
    </div>

    <div class="row">
        <!-- Box Berita -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 card-stats p-3">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <small class="text-uppercase fw-bold text-primary">Total Berita</small>
                        <h2 class="fw-bold m-0">{{ $totalBerita }}</h2>
                    </div>
                    <i class="bi bi-newspaper fs-1 text-light"></i>
                </div>
            </div>
        </div>

        <!-- Box Pengumuman -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 p-3" style="border-left: 5px solid #1cc88a;">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <small class="text-uppercase fw-bold text-success">Total Pengumuman</small>
                        <h2 class="fw-bold m-0">{{ $totalPengumuman }}</h2>
                    </div>
                    <i class="bi bi-megaphone fs-1 text-light"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 fw-bold">3 Berita Terbaru</div>
                <div class="card-body">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Judul</th>
                                <th>Tanggal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($beritaTerbaru as $b)
                            <tr>
                                <td class="fw-bold">{{ $b->judul }}</td>
                                <td>{{ $b->created_at->format('d M Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.berita.edit', $b->id) }}" class="btn btn-sm btn-info text-white"><i class="bi bi-pencil"></i> Edit</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection