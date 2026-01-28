@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<div class="container py-4" style="font-family: 'Inter', sans-serif;">

    <div class="row mb-5 align-items-center">
        <div class="col">
            <h3 class="fw-bold text-blue-900 m-0">📊 Dashboard Admin</h3>
            <p class="text-muted mb-0">Ringkasan data sistem manajemen wisata Anda.</p>
        </div>
        <div class="col-auto">
            <span class="badge bg-blue-50 text-primary px-3 py-2 rounded-pill">
                <i class="fa-regular fa-calendar-check me-1"></i> {{ date('d M Y') }}
            </span>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-primary border-4 rounded-4 hover-shadow transition">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-uppercase text-muted small fw-bold mb-1">Total Wisata</h6>
                            <h2 class="fw-bold text-primary mb-0">
                                {{ $totalWisata }}
                            </h2>
                        </div>
                        <div class="bg-blue-50 p-3 rounded-circle">
                            <i class="fa-solid fa-map-location-dot fa-2xl text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-success border-4 rounded-4 hover-shadow transition">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-uppercase text-muted small fw-bold mb-1">Kategori Aktif</h6>
                            <h2 class="fw-bold text-success mb-0">
                                {{ count($wisataPerKategori) }}
                            </h2>
                        </div>
                        <div class="bg-green-50 p-3 rounded-circle">
                            <i class="fa-solid fa-layer-group fa-2xl text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm border-0 rounded-4 h-100 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between">
                    <h6 class="fw-bold mb-0 text-blue-900"><i class="fa-solid fa-chart-column me-2 text-primary"></i>Jumlah Data Wisata</h6>
                    <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                </div>
                <div class="card-body px-4 pb-4">
                    <canvas id="wisataChart" style="min-height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm border-0 rounded-4 h-100 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold mb-0 text-blue-900"><i class="fa-solid fa-chart-pie me-2 text-primary"></i>Wisata per Kategori</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="chart-container position-relative" style="margin: auto; width: 85%;">
                        <canvas id="kategoriChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
    body { background-color: #f8fafc; }
    .text-blue-900 { color: #1e3a8a; }
    .bg-blue-50 { background-color: #eff6ff; }
    .bg-green-50 { background-color: #f0fdf4; }
    .rounded-4 { border-radius: 1rem !important; }
    .transition { transition: all 0.3s ease; }
    .hover-shadow:hover { 
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(30, 58, 138, 0.1) !important;
    }
    canvas { width: 100% !important; }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Config global untuk Chart.js
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.color = '#64748b';

    // BAR CHART
    new Chart(document.getElementById('wisataChart'), {
        type: 'bar',
        data: {
            labels: ['Total Data'],
            datasets: [{
                label: 'Jumlah Wisata',
                data: [{{ $totalWisata }}],
                backgroundColor: '#3b82f6',
                borderRadius: 10,
                barThickness: 50,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    grid: { color: '#f1f5f9', drawBorder: false }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // PIE CHART (DOUGHNUT)
    
    new Chart(document.getElementById('kategoriChart'), {
        type: 'doughnut', 
        data: {
            labels: [
                @foreach($wisataPerKategori as $k)
                    '{{ $k->nama_kategori }}',
                @endforeach
            ],
            datasets: [{
                data: [
                    @foreach($wisataPerKategori as $k)
                        {{ $k->wisatas_count }},
                    @endforeach
                ],
                backgroundColor: [
                    '#3b82f6', // Blue
                    '#10b981', // Green
                    '#f59e0b', // Amber
                    '#ef4444', // Red
                    '#8b5cf6', // Violet
                    '#ec4899', // Pink
                    '#06b6d4', // Cyan
                    '#f97316'  // Orange
                ],
                borderWidth: 4,
                borderColor: '#ffffff',
                hoverOffset: 15
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 25,
                        font: { size: 12, weight: '600' }
                    }
                },
                tooltip: {
                    padding: 12,
                    backgroundColor: 'rgba(255, 255, 255, 0.95)',
                    titleColor: '#1e3a8a',
                    bodyColor: '#64748b',
                    borderColor: '#e2e8f0',
                    borderWidth: 1,
                    displayColors: true,
                    boxPadding: 6
                }
            },
            cutout: '72%'
        }
    });
</script>
@endsection