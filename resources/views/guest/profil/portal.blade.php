@extends('layouts.guest_sidebar')

@section('content')
<div class="container-fluid">
    <h2 class="fw-bold mb-4 text-dark">Profil Sekolah</h2>

    <div class="row">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 15px;">
                <h5 class="fw-bold text-primary mb-3">Visi & Misi</h5>
                <p style="line-height: 1.8;">{!! nl2br(e($profil->visi_misi)) !!}</p>
                <hr>
                <h5 class="fw-bold text-primary mb-3">Sejarah</h5>
                <p style="text-align: justify;">{{ $profil->sejarah }}</p>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-diagram-3"></i> Struktur Organisasi</h5>
                <table class="table table-bordered small">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Jabatan</th>
                            <th>Nama</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($strukturs as $s)
                        <tr>
                            <td class="fw-bold">{{ $s->jabatan }}</td>
                            <td>{{ $s->nama_pengurus }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="text-center">Data belum tersedia</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection