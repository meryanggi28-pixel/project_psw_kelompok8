@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="fw-bold mb-4 text-dark">Kelola Profil & Struktur</h2>

 @if ($profil)
    <form action="{{ route('admin.profil.update', $profil->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 15px;">
            <div class="mb-3">
                <label class="fw-bold">Sejarah</label>
                <textarea name="sejarah" class="form-control" rows="4">{{ $profil->sejarah }}</textarea>
            </div>
            <div class="mb-3">
                <label class="fw-bold">Visi & Misi</label>
                <textarea name="visi_misi" class="form-control" rows="4">{{ $profil->visi_misi }}</textarea>
            </div>
            <div class="mb-3">
                <label class="fw-bold">Tugas & Tanggung Jawab</label>
                <textarea name="tugas_tanggung_jawab" class="form-control" rows="4">{{ $profil->tugas_tanggung_jawab }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary shadow-sm">Simpan Perubahan Profil</button>
        </div>
    </form>
@else
    <div class="alert alert-warning mb-4">
        Data profil belum ada di database. Tambahkan 1 baris di tabel <code>profils</code> lewat phpMyAdmin agar form edit muncul.
    </div>
@endif

    <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
        <h5 class="fw-bold mb-3">Tabel Struktur Organisasi</h5>
        <form action="{{ route('admin.struktur.store') }}" method="POST" class="row g-2 mb-4">
            @csrf
            <div class="col-md-5">
                <input type="text" name="jabatan" class="form-control" placeholder="Jabatan (Kepala Sekolah, dll)" required>
            </div>
            <div class="col-md-5">
                <input type="text" name="nama_pengurus" class="form-control" placeholder="Nama Lengkap" required>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-success w-100">+ Tambah Baris</button>
            </div>
        </form>

        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Jabatan</th>
                    <th>Nama</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($strukturs as $s)
                <tr>
                    <td class="fw-bold">{{ $s->jabatan }}</td>
                    <td>{{ $s->nama_pengurus }}</td>
                    <td class="text-center">
                        <form action="{{ route('admin.struktur.destroy', $s->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection