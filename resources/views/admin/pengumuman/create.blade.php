@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
            <h2 class="fw-bold text-dark">Buat Pengumuman Baru</h2>
            <p class="text-muted">Gunakan form ini untuk mengunggah pengumuman resmi dan file pendukung.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                <form action="{{ route('admin.pengumuman.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Judul -->
                    <div class="mb-3">
                        <label class="fw-bold text-dark mb-2">Judul Pengumuman</label>
                        <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" 
                               value="{{ old('judul') }}" placeholder="Contoh: Jadwal Ujian Tengah Semester" required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label class="fw-bold text-dark mb-2">Deskripsi Ringkas</label>
                        <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" 
                                  rows="4" placeholder="Jelaskan secara singkat isi pengumuman ini..." required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Upload File (Penting Sesuai PDF) -->
                    <div class="mb-4">
                        <label class="fw-bold text-dark mb-2">Pilih Dokumen (PDF, Word, atau Zip)</label>
                        <div class="input-group">
                            <input type="file" name="file_pengumuman" class="form-control @error('file_pengumuman') is-invalid @enderror" required>
                            <span class="input-group-text bg-light"><i class="bi bi-file-earmark-arrow-up"></i></span>
                        </div>
                        <small class="text-muted">*Maksimal ukuran file: 5MB. Format yang diizinkan: .pdf, .doc, .docx, .zip</small>
                        @error('file_pengumuman')
                            <div class="text-danger small mt-1"><strong>{{ $message }}</strong></div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow-sm">
                            <i class="bi bi-send-check me-2"></i> Terbitkan Pengumuman
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Kolom Info samping -->
        <div class="col-md-4">
            <div class="card border-0 bg-info bg-opacity-10 p-4 mb-3" style="border-radius: 15px; border-left: 5px solid #0dcaf0 !important;">
                <h6 class="fw-bold text-info"><i class="bi bi-info-circle-fill me-2"></i> Catatan Tugas</h6>
                <p class="small text-dark mb-0">Berdasarkan instruksi Tugas Besar, setiap pengumuman <strong>wajib</strong> menyertakan satu file yang diunggah untuk dapat diakses oleh publik.</p>
            </div>
            <div class="card border-0 bg-warning bg-opacity-10 p-4" style="border-radius: 15px; border-left: 5px solid #ffc107 !important;">
                <h6 class="fw-bold text-warning"><i class="bi bi-exclamation-triangle-fill me-2"></i> Tips Visual</h6>
                <p class="small text-dark mb-0">Pastikan judul pengumuman singkat dan padat agar mudah terbaca di dashboard siswa.</p>
            </div>
        </div>
    </div>
</div>
@endsection