@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="fw-bold mb-4">Buat Pengumuman Baru</h2>
    <div class="card border-0 shadow-sm p-4" style="border-radius: 15px; max-width: 700px;">
        <form action="{{ route('admin.pengumuman.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="fw-bold">Judul Pengumuman</label>
                <input type="text" name="judul" class="form-control" required placeholder="Contoh: Jadwal Ujian Semester">
            </div>
            <div class="mb-3">
                <label class="fw-bold">Deskripsi Ringkas</label>
                <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mb-4">
                <label class="fw-bold">Pilih File (PDF/Word/Zip)</label>
                <input type="file" name="file_pengumuman" class="form-control" required>
                <small class="text-muted text-danger">*Maksimal ukuran file: 5MB</small>
            </div>
            <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow">Terbitkan Pengumuman</button>
        </form>
    </div>
</div>
@endsection