@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Kelola Galeri Foto</h2>
    </div>

    <div class="card border-0 shadow-sm p-4 mb-4">
        <h5 class="fw-bold mb-3">Tambah Foto Baru</h5>
        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
            @csrf
            <div class="col-md-6">
                <input type="text" name="judul" class="form-control" placeholder="Judul Foto / Kegiatan" required>
            </div>
            <div class="col-md-4">
                <input type="file" name="gambar" class="form-control" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Upload</button>
            </div>
        </form>
    </div>

    <div class="row">
        @foreach($galeris as $g)
        <div class="col-md-3 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <img src="{{ asset('images/galeri/'.$g->gambar) }}" class="card-img-top" style="height: 150px; object-fit: cover;">
                <div class="card-body p-2 d-flex justify-content-between align-items-center">
                    <small class="fw-bold">{{ Str::limit($g->judul, 20) }}</small>
                    <form action="{{ route('admin.galeri.destroy', $g->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection