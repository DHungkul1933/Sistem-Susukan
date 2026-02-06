<?php

$total_warga = $stats['total_warga'] ?? 0;
$kk_count = $stats['kk_count'] ?? 0;
$selesai_count = $stats['selesai_count'] ?? 0;
$total_keluhan = $stats['total_keluhan'] ?? 0;
$dataRT = $dataRT ?? [];
$dataGender = $dataGender ?? [];
$page = $_GET['page'] ?? 'statistik';
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --primary: #6366f1;
        --primary-grad: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        --success-grad: linear-gradient(135deg, #10b981 0%, #059669 100%);
        --glass-bg: rgba(255, 255, 255, 0.7);
        --glass-border: rgba(255, 255, 255, 0.3);
    }

    body {
        background: radial-gradient(circle at top right, #fdf2f8, #f0f9ff);
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #1e293b;
        min-height: 100vh;
    }

    .navbar-kadus {
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-bottom: 1px solid var(--glass-border);
        padding: 0.8rem 2rem;
        border-radius: 0 0 24px 24px;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
    }

    .navbar-brand span {
        font-weight: 800;
        background: var(--primary-grad);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: -0.5px;
    }

    .nav-menu-link {
        color: #64748b;
        font-weight: 700;
        padding: 0.5rem 1rem;
        border-radius: 16px;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .nav-icon-box {
        width: 38px;
        height: 38px;
        background: var(--primary-grad);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }

    .nav-menu-link:hover {
        color: var(--primary);
        background: rgba(255, 255, 255, 0.8);
    }

    .nav-menu-link.active {
        color: white !important;
        background: var(--primary-grad);
        box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.4);
    }

    .nav-menu-link.active .nav-icon-box {
        background: rgba(255, 255, 255, 0.15);
    }

    .btn-logout {
        width: 42px; height: 42px;
        border-radius: 12px;
        background: #fee2e2;
        color: #ef4444;
        display: flex; align-items: center; justify-content: center;
        text-decoration: none;
        transition: all 0.3s;
        border: 1px solid rgba(239, 68, 68, 0.1);
    }

    .btn-logout:hover { background: #ef4444; color: white; transform: translateY(-2px); }

    .avatar-circle {
        width: 42px; height: 42px;
        border-radius: 12px;
        background: var(--primary-grad);
        color: white;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700;
    }

    .glass-card {
        background: var(--glass-bg);
        backdrop-filter: blur(12px);
        border: 1px solid var(--glass-border);
        border-radius: 28px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        transition: transform 0.3s ease;
    }

    .glass-card:hover { transform: translateY(-5px); }

    .stat-title {
        font-weight: 800;
        background: linear-gradient(to right, #1e293b, #6366f1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .icon-circle {
        width: 50px; height: 50px;
        border-radius: 15px;
        display: flex; align-items: center; justify-content: center;
        color: white; margin-bottom: 15px;
    }

    @media print {
        .no-print { display: none !important; }
        body { background: white; }
        .glass-card { border: 1px solid #eee; box-shadow: none; }
    }
</style>

<nav class="navbar navbar-expand-lg navbar-kadus sticky-top mb-5">
    <div class="container-fluid px-md-4">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <div class="nav-icon-box me-3 shadow-sm">
                <i class="fas fa-city text-white"></i>
            </div>
            <span>SUSUKAN GIRANG</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto gap-2">
                <li>
                    <a href="?page=dashboard" class="nav-menu-link <?= ($page == 'dashboard') ? 'active' : '' ?>">
                        <div class="nav-icon-box">
                            <i class="fas fa-home-alt"></i>
                        </div>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="?page=statistik" class="nav-menu-link <?= ($page == 'statistik') ? 'active' : '' ?>">
                        <div class="nav-icon-box">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        Statistik
                    </a>
                </li>
                <li>
                    <a href="?page=keluhan" class="nav-menu-link <?= ($page == 'keluhan') ? 'active' : '' ?>">
                        <div class="nav-icon-box">
                            <i class="fas fa-envelope-open-text"></i>
                        </div>
                        Keluhan
                    </a>
                </li>
            </ul>
            
            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                <div class="text-end d-none d-md-block">
                    <div class="fw-bold text-dark small leading-tight">Bpk. Kadus</div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3" style="font-size: 0.6rem;">KEPALA DUSUN</span>
                </div>
                
                <div class="avatar-circle shadow-sm">K</div>

                <a href="dashboard.php?page=logout" class="btn-logout shadow-sm" title="Keluar" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid px-4 pb-5">
    <div class="d-md-flex justify-content-between align-items-center mb-5 no-print">
        <div>
            <h2 class="stat-title mb-1">Visualisasi Data Dusun</h2>
            <p class="text-secondary fw-medium">Laporan Real-time • Susukan Girang</p>
        </div>
        <button onclick="window.print()" class="btn btn-white shadow-sm border rounded-pill px-4 fw-bold text-primary">
            <i class="fas fa-print me-2"></i> Cetak Laporan
        </button>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="glass-card p-4 h-100 border-0">
                <div class="icon-circle shadow" style="background: var(--primary-grad);">
                    <i class="fas fa-users"></i>
                </div>
                <div class="text-secondary small fw-bold text-uppercase mb-1">Total Warga</div>
                <h2 class="fw-800 text-dark mb-0"><?= number_format($total_warga); ?></h2>
                <small class="text-muted">Jiwa terdaftar</small>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="glass-card p-4 h-100 border-0">
                <div class="icon-circle shadow" style="background: var(--success-grad);">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="text-secondary small fw-bold text-uppercase mb-1">Keluhan Selesai</div>
                <h2 class="fw-800 text-dark mb-0"><?= number_format($selesai_count); ?></h2>
                <small class="text-muted">Aspirasi teratasi</small>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="glass-card p-4 h-100 border-0">
                <div class="icon-circle shadow" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                    <i class="fas fa-home"></i>
                </div>
                <div class="text-secondary small fw-bold text-uppercase mb-1">Total KK</div>
                <h2 class="fw-800 text-dark mb-0"><?= number_format($kk_count); ?></h2>
                <small class="text-muted">Kepala Keluarga</small>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="glass-card p-4 h-100 border-0">
                <div class="icon-circle shadow" style="background: linear-gradient(135deg, #ec4899 0%, #be185d 100%);">
                    <i class="fas fa-comment-alt"></i>
                </div>
                <div class="text-secondary small fw-bold text-uppercase mb-1">Total Keluhan</div>
                <h2 class="fw-800 text-dark mb-0"><?= number_format($total_keluhan); ?></h2>
                <small class="text-muted">Masuk bulan ini</small>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="glass-card p-4 h-100">
                <h5 class="fw-bold mb-4"><i class="fas fa-chart-bar me-2 text-primary"></i>Populasi Per RT</h5>
                <div style="height: 350px;"><canvas id="chartRT"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-card p-4 h-100 text-center">
                <h5 class="fw-bold mb-4 text-start"><i class="fas fa-venus-mars me-2 text-primary"></i>Komposisi Gender</h5>
                <div style="height: 300px;"><canvas id="chartGender"></canvas></div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rawRT = <?= json_encode($dataRT); ?>;
        const rawGender = <?= json_encode($dataGender); ?>;
        
        const ctxRT = document.getElementById('chartRT').getContext('2d');
        new Chart(ctxRT, {
            type: 'bar',
            data: {
                labels: rawRT.map(item => 'RT ' + (item.rt || '00')),
                datasets: [{
                    label: 'Jumlah Jiwa',
                    data: rawRT.map(item => item.jumlah),
                    backgroundColor: '#6366f1',
                    borderRadius: 12,
                    hoverBackgroundColor: '#a855f7'
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { display: false } },
                    x: { grid: { display: false } }
                }
            }
        });

        new Chart(document.getElementById('chartGender'), {
            type: 'doughnut',
            data: {
                labels: rawGender.map(item => item.jenis_kelamin),
                datasets: [{
                    data: rawGender.map(item => item.jumlah),
                    backgroundColor: ['#0ea5e9', '#ec4899'],
                    hoverOffset: 20,
                    borderWidth: 0
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                cutout: '75%',
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 20, font: { weight: 'bold' } } }
                }
            }
        });
    });
</script>