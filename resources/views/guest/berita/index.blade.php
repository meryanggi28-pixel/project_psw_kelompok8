@extends('layouts.guest')

@section('content')
<h2 class="fw-bold mb-4">Berita Sekolah</h2>
<div class="row">
    @foreach($beritas as $b)
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm border-0">
            <img src="{{ asset('images/'.$b->gambar) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title fw-bold">{{ $b->judul }}</h5>
                <p class="card-text text-muted">{{ Str::limit($b->isi, 100) }}</p>
                <a href="{{ route('berita.show', $b->id) }}" class="btn btn-primary btn-sm">Selengkapnya</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection