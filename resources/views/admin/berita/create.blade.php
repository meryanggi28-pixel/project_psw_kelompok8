@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white fw-bold pt-3 px-4">Tambah Berita Baru</div>
                <div class="card-body p-4">
                    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                    <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Judul Berita</label>
                            <input type="text" name="judul" class="form-control" placeholder="Ketik judul berita..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Isi Berita</label>
                            <textarea name="isi" rows="6" class="form-control" placeholder="Tulis konten berita di sini..." required></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold small">Upload Gambar Berita</label>
                            <input type="file" name="gambar" class="form-control" required>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('berita.index') }}" class="btn btn-light">Batal</a>
                            <button type="submit" class="btn btn-primary px-4">Simpan Berita</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection