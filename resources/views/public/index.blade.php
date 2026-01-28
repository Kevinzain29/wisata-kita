@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="container py-5">
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h2 class="fw-bold text-blue-900 mb-2">🌴 Jelajahi Destinasi Wisata</h2>
            <p class="text-muted">Temukan tempat liburan impian Anda dengan mudah</p>
            <div class="mx-auto bg-primary rounded-pill" style="width: 60px; height: 4px;"></div>
        </div>
    </div>

    <div class="row">
    @foreach ($wisatas as $w)
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden wisata-card">
                
                <div class="position-relative">
                    @if($w->gambar)
                        <img src="{{ asset('storage/'.$w->gambar) }}"
                             class="card-img-top"
                             style="height:220px; object-fit:cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height:220px;">
                            <i class="fa-solid fa-image fa-3x text-muted"></i>
                        </div>
                    @endif
                    
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge bg-blue-glass backdrop-blur px-3 py-2 rounded-pill shadow-sm">
                            {{ $w->category->nama_kategori ?? 'Umum' }}
                        </span>
                    </div>
                </div>

                <div class="card-body p-4">
                    <h5 class="fw-bold text-blue-900 mb-2">{{ $w->nama }}</h5>

                    <p class="text-muted small mb-3">
                        <i class="fa-solid fa-location-dot text-primary me-1"></i> {{ $w->lokasi }}
                    </p>

                    <div class="mb-3">
                        @foreach($w->facilities->take(3) as $f)
                            <span class="badge bg-light text-primary border border-primary-subtle rounded-pill fw-normal me-1" style="font-size: 0.7rem;">
                                {{ $f->nama_fasilitas }}
                            </span>
                        @endforeach
                    </div>

                    <div class="d-grid mt-auto">
                        <button class="btn btn-primary rounded-pill fw-semibold shadow-sm py-2"
                                data-bs-toggle="modal"
                                data-bs-target="#modal{{ $w->id }}">
                            <i class="fa-solid fa-eye me-2"></i> Lihat Detail
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal{{ $w->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 rounded-4 shadow-lg">

                    <div class="modal-header border-0 pb-0">
                        <button type="button" class="btn-close bg-light rounded-circle p-2" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4 pt-0">
                        @if($w->gambar)
                            <img src="{{ asset('storage/'.$w->gambar) }}"
                                 class="img-fluid mb-4 rounded-4 shadow-sm"
                                 style="max-height:350px; object-fit:cover; width:100%;">
                        @endif

                        <div class="row align-items-center mb-3">
                            <div class="col">
                                <h3 class="fw-bold text-blue-900 mb-1">{{ $w->nama }}</h3>
                                <span class="text-primary fw-semibold"><i class="fa-solid fa-location-dot me-1"></i> {{ $w->lokasi }}</span>
                            </div>
                            <div class="col-auto text-end">
                                <span class="badge bg-blue-50 text-primary px-3 py-2 rounded-pill">
                                    {{ $w->category->nama_kategori ?? '-' }}
                                </span>
                            </div>
                        </div>

                        <hr class="text-muted opacity-25">

                        <h6 class="fw-bold text-blue-900 mb-2 mt-4"><i class="fa-solid fa-align-left me-2 text-primary"></i>Deskripsi</h6>
                        <p class="text-muted leading-relaxed">
                            {{ $w->deskripsi }}
                        </p>

                        <h6 class="fw-bold text-blue-900 mb-3 mt-4"><i class="fa-solid fa-concierge-bell me-2 text-primary"></i>Fasilitas Tersedia</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @if($w->facilities->count())
                                @foreach($w->facilities as $f)
                                    <div class="px-3 py-2 bg-blue-50 text-primary border border-blue-100 rounded-3 small fw-semibold">
                                        <i class="fa-solid fa-check-circle me-1 text-success"></i> {{ $f->nama_fasilitas }}
                                    </div>
                                @endforeach
                            @else
                                <span class="text-muted italic small text-center w-100">Belum ada fasilitas yang terdaftar.</span>
                            @endif
                        </div>
                    </div>

                    <div class="modal-footer border-0 p-4">
                        <button class="btn btn-light px-4 rounded-pill" data-bs-dismiss="modal">Tutup</button>
                        <a href="https://maps.google.com/?q={{ $w->nama }} {{ $w->lokasi }}" target="_blank" class="btn btn-primary px-4 rounded-pill">
                            <i class="fa-solid fa-route me-2"></i> Buka di Maps
                        </a>
                    </div>

                </div>
            </div>
        </div>

    @endforeach
    </div>
</div>

<style>
    body { background-color: #f8fafc; }
    .text-blue-900 { color: #1e3a8a; }
    .bg-blue-50 { background-color: #eff6ff; }
    .bg-blue-glass { background-color: rgba(13, 110, 253, 0.8); color: white; }
    .backdrop-blur { backdrop-filter: blur(4px); }
    .rounded-4 { border-radius: 1.25rem !important; }
    
    .wisata-card {
        transition: all 0.3s cubic-bezier(.25,.8,.25,1);
    }
    
    .wisata-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(30, 58, 138, 0.15) !important;
    }

    .leading-relaxed { line-height: 1.8; }
    
    /* Memperhalus tampilan scrollbar modal */
    .modal-dialog-scrollable .modal-body {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }
</style>
@endsection