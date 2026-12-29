@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark m-0">Kelola Berita Sekolah</h2>
            <p class="text-muted">Daftar semua artikel dan pengumuman kegiatan sekolah.</p>
        </div>
        <a href="{{ route('admin.berita.create') }}" class="btn btn-primary px-4 shadow-sm">
            <i class="bi bi-plus-lg"></i> Tambah Berita Baru
        </a>
    </div>


    <div class="card shadow-sm border-0" style="border-radius: 15px;">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">NO</th>
                            <th width="15%">GAMBAR</th>
                            <th width="40%">JUDUL</th>
                            <th width="20%">TANGGAL TERBIT</th>
                            <th width="20%" class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($beritas as $key => $b)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                <img src="{{ asset('images/'.$b->gambar) }}" class="rounded shadow-sm" width="80" height="50" style="object-fit: cover;">
                            </td>
                            <td>
                                <span class="fw-bold text-dark">{{ $b->judul }}</span>
                            </td>
                            <td>{{ $b->created_at->format('d M Y') }}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('berita.show', $b->id) }}" class="btn btn-sm btn-info text-white me-1 rounded">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                    <a href="{{ route('admin.berita.edit', $b->id) }}" class="btn btn-sm btn-warning text-white me-1 rounded">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.berita.destroy', $b->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger rounded" onclick="return confirm('Apakah Anda yakin ingin menghapus berita ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($beritas->isEmpty())
                <div class="text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="100" class="mb-3 opacity-25">
                    <p class="text-muted">Belum ada berita. Silakan klik tombol <strong>Tambah Berita</strong>.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection