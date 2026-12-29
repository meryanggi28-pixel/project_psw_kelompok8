@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark m-0">Kelola Pengumuman</h2>
            <p class="text-muted">Manajemen file dan informasi resmi sekolah.</p>
        </div>
        <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-primary shadow-sm px-4">
            <i class="bi bi-upload"></i> Upload Pengumuman
        </a>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-body p-4">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>TANGGAL</th>
                        <th>JUDUL PENGUMUMAN</th>
                        <th>FILE</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengumumans as $p)
                    <tr>
                        <td>{{ $p->created_at->format('d/m/Y') }}</td>
                        <td><span class="fw-bold text-dark">{{ $p->judul }}</span></td>
                        <td>
                            <a href="{{ asset('uploads/pengumuman/'.$p->file_path) }}" target="_blank" class="badge bg-info text-decoration-none">
                                <i class="bi bi-file-earmark-text"></i> Lihat File
                            </a>
                        </td>
                        <td class="text-center">
                            <form action="{{ route('admin.pengumuman.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection