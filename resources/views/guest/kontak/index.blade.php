@extends('layouts.guest')

@section('content')
<div class="container-fluid kontak-wrapper">
    <!-- Header -->
    <div class="row mb-3">
        <div class="col-12">
            <h2 class="fw-bold mb-1">Hubungi Kami</h2>
            <p class="text-muted">Kami siap membantu Anda.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm mb-4 p-4">
                <h5 class="fw-bold">Alamat Kantor</h5>
                <p class="mb-0">{{ $kontak->alamat }}</p>
            </div>

            <div class="card border-0 shadow-sm mb-4 p-4">
                <h5 class="fw-bold">Email Resmi</h5>
                <p class="mb-0">{{ $kontak->email }}</p>
            </div>

            <div class="card border-0 shadow-sm mb-4 p-4">
                <h5 class="fw-bold">Telepon / WhatsApp</h5>
                <p class="mb-0">{{ $kontak->telepon }}</p>
            </div>

            <div class="card border-0 bg-dark text-white p-4">
                <h6 class="fw-bold mb-3">Jam Operasional</h6>
                <div class="d-flex justify-content-between">
                    <span>Senin - Jumat</span>
                    <span>07:30 - 15:30</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Sabtu</span>
                    <span>08:00 - 12:30</span>
                </div>
            </div>
        </div>

        <!-- Right -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm overflow-hidden map-card">
                <div class="card-header bg-white border-0">
                    <h5 class="fw-bold mb-0">Lokasi Kami</h5>
                </div>
                <div class="card-body p-0">
                    <iframe
                        src="{{ $kontak->map_iframe }}"
                        style="border:0; width:100%; height:100%;"
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.kontak-wrapper {
    min-height: calc(100vh - 80px); /* navbar height */
}

.map-card {
    min-height: 550px;
}
</style>
@endsection
