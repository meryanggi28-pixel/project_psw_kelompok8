@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h2 class="fw-bold mb-4">Kelola Kontak Sekolah</h2>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
        <form action="{{ route('admin.kontak.update', $kontak->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="fw-bold">Alamat Lengkap</label>
                <input type="text" name="alamat" class="form-control" value="{{ $kontak->alamat }}">
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $kontak->email }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold">Nomor Telepon</label>
                    <input type="text" name="telepon" class="form-control" value="{{ $kontak->telepon }}">
                </div>
            </div>
            <div class="mb-3">
                <label class="fw-bold">URL Google Maps Iframe (Opsional)</label>
                <textarea name="map_iframe" class="form-control" rows="3">{{ $kontak->map_iframe }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection