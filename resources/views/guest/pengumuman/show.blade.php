@extends('layouts.guest_sidebar')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h2 class="fw-bold text-dark">Detail Pengumuman</h2>
        <p class="text-muted">Informasi resmi SMA BTB</p>
    </div>

    <a href="{{ route('pengumuman.index') }}" class="btn btn-light mb-4 rounded-pill">
        ← Kembali
    </a>

    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-5">

            <h3 class="fw-bold mb-3">{{ $pengumuman->judul }}</h3>
            <p class="text-muted mb-4">{{ $pengumuman->created_at->format('d F Y') }}</p>

            <hr>

            <div style="line-height: 1.8; text-align: justify;">
                {!! nl2br(e($pengumuman->deskripsi)) !!}
            </div>

            @if($pengumuman->file_path)
                <div class="mt-4 text-center">
                    @php
                        $ext = pathinfo($pengumuman->file_path, PATHINFO_EXTENSION);
                    @endphp

                    @if(in_array(strtolower($ext), ['pdf']))
                        <iframe src="{{ asset('uploads/pengumuman/'.$pengumuman->file_path) }}"
                                width="100%" height="500" style="border-radius:10px;"></iframe>
                    @elseif(in_array(strtolower($ext), ['jpg','jpeg','png']))
                        <img src="{{ asset('uploads/pengumuman/'.$pengumuman->file_path) }}"
                             class="img-fluid rounded" alt="{{ $pengumuman->judul }}">
                    @else
                        <a href="{{ asset('uploads/pengumuman/'.$pengumuman->file_path) }}"
                           class="btn btn-primary rounded-pill px-5" target="_blank">
                            Lihat / Download File
                        </a>
                    @endif
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
