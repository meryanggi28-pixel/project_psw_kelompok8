@extends('layouts.guest')

@section('content')
<div class="container py-5">

    <h2 class="fw-bold mb-4">Galeri Kegiatan Sekolah</h2>

    <div class="row">
        @forelse($galeris as $g)
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                    <img 
                        src="{{ asset('images/galeri/'.$g->gambar) }}" 
                        class="card-img-top"
                        style="height: 250px; object-fit: cover;"
                        alt="{{ $g->judul }}"
                    >
                    <div class="card-body text-center">
                        <h6 class="fw-bold mb-0">{{ $g->judul }}</h6>
                    </div>
                </div>
            </div>
        @empty
            {{-- EMPTY STATE --}}
            <div class="col-12">
                <div class="d-flex flex-column justify-content-center align-items-center py-5 text-muted">
                    <i class="bi bi-images fs-1 mb-3"></i>
                    <p class="mb-0">Belum ada koleksi foto.</p>
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection
