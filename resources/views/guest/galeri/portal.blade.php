@extends('layouts.guest_sidebar')

@section('content')
<div class="container-fluid">
    <h2 class="fw-bold mb-4">Galeri Kegiatan Sekolah</h2>
    <div class="row">
        @forelse($galeris as $g)
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                <img src="{{ asset('images/galeri/'.$g->gambar) }}" class="img-fluid" style="height: 250px; width: 100%; object-fit: cover;">
                <div class="card-body bg-white text-center">
                    <h6 class="fw-bold m-0">{{ $g->judul }}</h6>
                </div>
            </div>
        </div>
        @empty
        <p class="text-center text-muted">Belum ada koleksi foto.</p>
        @endforelse
    </div>
</div>
@endsection