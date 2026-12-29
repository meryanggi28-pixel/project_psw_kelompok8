@extends('layouts.guest_sidebar')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-5">
        <div class="col-md-12">
            <h2 class="fw-bold text-dark mb-1">Hubungi Kami</h2>
            <p class="text-muted">Kami siap membantu Anda. Silakan hubungi kami melalui saluran di bawah ini.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Kolom Kiri: Info Detail -->
        <div class="col-lg-5">
            <!-- Alamat Card -->
            <div class="card border-0 shadow-sm mb-4 p-4 hover-lift" style="border-radius: 20px;">
                <div class="d-flex align-items-start">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-4 me-4">
                        <i class="bi bi-geo-alt-fill text-primary fs-3"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Alamat Kantor</h5>
                        <p class="text-secondary mb-0" style="line-height: 1.6;">{{ $kontak->alamat }}</p>
                    </div>
                </div>
            </div>

            <!-- Email Card -->
            <div class="card border-0 shadow-sm mb-4 p-4 hover-lift" style="border-radius: 20px;">
                <div class="d-flex align-items-start">
                    <div class="bg-success bg-opacity-10 p-3 rounded-4 me-4">
                        <i class="bi bi-envelope-at-fill text-success fs-3"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Email Resmi</h5>
                        <p class="text-secondary mb-0">{{ $kontak->email }}</p>
                    </div>
                </div>
            </div>

            <!-- Telepon Card -->
            <div class="card border-0 shadow-sm mb-4 p-4 hover-lift" style="border-radius: 20px;">
                <div class="d-flex align-items-start">
                    <div class="bg-info bg-opacity-10 p-3 rounded-4 me-4">
                        <i class="bi bi-telephone-forward-fill text-info fs-3"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1">Telepon / WhatsApp</h5>
                        <p class="text-secondary mb-0">{{ $kontak->telepon }}</p>
                    </div>
                </div>
            </div>

            <!-- Jam Kerja Card (Extra Detail Professional) -->
            <div class="card border-0 bg-dark text-white p-4 shadow-sm" style="border-radius: 20px;">
                <h6 class="fw-bold mb-3"><i class="bi bi-clock me-2 text-warning"></i> Jam Operasional</h6>
                <div class="d-flex justify-content-between small opacity-75 mb-2">
                    <span>Senin - Jumat</span>
                    <span>07:30 - 15:30 WIB</span>
                </div>
                <div class="d-flex justify-content-between small opacity-75">
                    <span>Sabtu</span>
                    <span>08:00 - 12:30 WIB</span>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Peta Interaktif -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm overflow-hidden h-100" style="border-radius: 20px; min-height: 450px;">
                <div class="card-header bg-white border-0 py-3 px-4">
                    <h5 class="fw-bold mb-0 text-dark">Lokasi Kami</h5>
                </div>
                <div class="card-body p-0">
                    @if($kontak->map_iframe)
                        <iframe 
                            src="{{ $kontak->map_iframe }}" 
                            width="100%" 
                            height="100%" 
                            style="border:0; min-height: 450px;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    @else
                        <div class="d-flex flex-column align-items-center justify-content-center h-100 py-5">
                            <i class="bi bi-map-fill fs-1 text-muted opacity-25 mb-3"></i>
                            <p class="text-muted">Peta lokasi belum dikonfigurasi oleh Admin.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }
</style>
@endsection