<?php 
// 1. Logika Routing & Mock Data (Hapus mock data jika variabel sudah ada dari Controller)
$page = $_GET['page'] ?? 'dashboard'; 
$role = $_SESSION['role'] ?? 'Kepala Dusun';

// Mock data untuk simulasi agar tidak error saat dicoba
$daftar_keluhan = $daftar_keluhan ?? [
    ['nama' => 'Budi Santoso', 'kategori' => 'Infrastruktur', 'isi_keluhan' => 'Lampu jalan di RT 03 mati sudah 3 hari.', 'tanggal' => date('Y-m-d H:i'), 'status' => 'Diproses'],
    ['nama' => 'Siti Aminah', 'kategori' => 'Keamanan', 'isi_keluhan' => 'Mohon jadwal siskamling diperketat lagi.', 'tanggal' => date('Y-m-d H:i'), 'status' => 'Selesai'],
];
$stats = $stats ?? ['selesai_count' => 12, 'total_warga' => 450];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Dusun - Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #6366f1;
            --primary-grad: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            --success-grad: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --dark-grad: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(255, 255, 255, 0.3);
        }

        body {
            background: radial-gradient(circle at top right, #fdf2f8, #f0f9ff);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
            min-height: 100vh;
        }

        /* --- Navbar --- */
        .navbar-kadus {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--glass-border);
            padding: 1rem 2rem;
            border-radius: 0 0 24px 24px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
        }

        .navbar-brand span {
            font-weight: 800;
            background: var(--primary-grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-menu-link {
            color: #64748b;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 16px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex; align-items: center; gap: 12px;
        }

        .nav-menu-link:hover { color: var(--primary); background: white; transform: translateX(5px); }
        .nav-menu-link.active { color: white; background: var(--primary-grad); box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.4); }

        /* --- Welcome Section Modern --- */
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(2deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        .welcome-section {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(168, 85, 247, 0.1) 100%), #ffffff;
            border: 1px solid var(--glass-border);
            padding: 3rem;
            border-radius: 32px;
            position: relative;
            overflow: hidden;
        }

        .circle-deco {
            position: absolute; border-radius: 50%; filter: blur(60px); z-index: 0; opacity: 0.3;
        }
        .deco-1 { width: 150px; height: 150px; background: #6366f1; top: -20px; left: -20px; }
        .deco-2 { width: 200px; height: 200px; background: #ec4899; bottom: -50px; right: 10%; }

        .hero-img { animation: float 4s ease-in-out infinite; }

        .stat-card {
            border-radius: 28px;
            border: 1px solid var(--glass-border) !important;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            padding: 1.5rem;
            transition: all 0.4s ease;
        }
        .stat-card:hover { transform: translateY(-10px); background: white; box-shadow: 0 20px 40px rgba(0,0,0,0.05); }

        .icon-box {
            width: 56px; height: 56px; border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; margin-bottom: 1.25rem;
        }

        .elegant-card {
            background: white;
            border: 1px solid rgba(0,0,0,0.05);
            border-radius: 20px;
            padding: 1.25rem;
            margin-bottom: 1rem;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }
        .elegant-card:hover { border-color: var(--primary); transform: scale(1.01); }
        .card-accent { position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: var(--primary-grad); }
        
        .status-pill {
            padding: 4px 12px; border-radius: 50px; font-size: 0.7rem; font-weight: 800;
        }
        .status-diproses { background: #fff7ed; color: #f97316; }
        .status-selesai { background: #f0fdf4; color: #10b981; }

        .avatar-circle {
            width: 45px; height: 45px; border-radius: 14px;
            background: var(--primary-grad); color: white;
            display: flex; align-items: center; justify-content: center; font-weight: 700;
        }

        .btn-logout {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #fee2e2; 
            color: #ef4444; 
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid rgba(239, 68, 68, 0.1);
        }

        .btn-logout:hover {
            background: #ef4444;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }
     
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-kadus sticky-top mb-5">
    <div class="container-fluid px-md-4">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <div class="bg-primary rounded-4 p-2 me-3 shadow-sm" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: var(--primary-grad) !important;">
                <i class="fas fa-city text-white"></i>
            </div>
            <span>SUSUKAN GIRANG</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto gap-2">
                <li><a href="?page=dashboard" class="nav-menu-link <?= ($page == 'dashboard') ? 'active' : '' ?>"><i class="fas fa-home-alt"></i> Dashboard</a></li>
                <li><a href="?page=statistik" class="nav-menu-link <?= ($page == 'statistik') ? 'active' : '' ?>"><i class="fas fa-chart-line"></i> Statistik</a></li>
                <li><a href="?page=keluhan" class="nav-menu-link <?= ($page == 'keluhan') ? 'active' : '' ?>"><i class="fas fa-envelope-open-text"></i> Keluhan</a></li>
            </ul>
            
            <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                <div class="text-end d-none d-md-block">
                    <div class="fw-bold text-dark small leading-tight">Bpk. Kadus</div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3" style="font-size: 0.6rem;">KEPALA DUSUN</span>
                </div>
                
                <div class="avatar-circle shadow-sm">K</div>

                <a href="dashboard.php?page=logout" class="btn-logout shadow-sm" title="Keluar dari Sistem" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="container px-md-5">
    <?php if ($page == 'dashboard'): ?>
        <div class="welcome-section mb-5 shadow-sm">
            <div class="circle-deco deco-1"></div>
            <div class="circle-deco deco-2"></div>
            <div class="row align-items-center position-relative">
                <div class="col-md-7">
                    <h1 class="display-5 fw-800 text-dark mb-3">Semangat Pagi, <br>Pak Kadus!</h1>
                    <p class="text-secondary fs-5 mb-4">Ada <span class="text-primary fw-bold"><?= count($daftar_keluhan) ?> aspirasi</span> baru masuk hari ini. Mari respon warga dengan sigap.</p>
                    <a href="?page=keluhan" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm" style="background: var(--primary-grad); border:none;">Lihat Aspirasi</a>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-xl-3 col-md-6">
                <div class="card stat-card border-0">
                    <div class="icon-box" style="background: #fff7ed; color: #f97316;"><i class="fas fa-hourglass-half"></i></div>
                    <div class="text-muted small fw-bold mb-1 text-uppercase">Proses</div>
                    <div class="h2 fw-800 mb-0"><?= count($daftar_keluhan); ?></div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card stat-card border-0">
                    <div class="icon-box" style="background: #f0fdf4; color: #10b981;"><i class="fas fa-check-circle"></i></div>
                    <div class="text-muted small fw-bold mb-1 text-uppercase">Selesai</div>
                    <div class="h2 fw-800 mb-0"><?= $stats['selesai_count']; ?></div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card stat-card border-0" style="background: var(--dark-grad); color: white;">
                    <div class="icon-box" style="background: rgba(255,255,255,0.1); color: white;"><i class="fas fa-users"></i></div>
                    <div class="text-white-50 small fw-bold mb-1 text-uppercase">Warga</div>
                    <div class="h2 fw-800 mb-0"><?= $stats['total_warga']; ?></div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card stat-card border-0" style="background: var(--primary-grad); color: white;">
                    <div class="icon-box" style="background: rgba(255,255,255,0.2); color: white;"><i class="fas fa-clock"></i></div>
                    <div class="h5 fw-700 mb-0"><?= date('H:i'); ?> WIB</div>
                    <div class="small opacity-75"><?= date('d M Y'); ?></div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-800 mb-0">Aspirasi Terbaru</h4>
                    <a href="?page=keluhan" class="btn btn-light btn-sm rounded-pill px-4">Lihat Semua</a>
                </div>
                
                <div class="complaint-list">
                    <?php foreach ($daftar_keluhan as $k): ?>
                        <div class="elegant-card shadow-sm">
                            <div class="card-accent"></div>
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <div class="avatar-circle"><?= substr($k['nama'],0,1) ?></div>
                                </div>
                                <div class="col">
                                    <div class="small text-primary fw-bold mb-1">#<?= $k['kategori'] ?></div>
                                    <h6 class="fw-bold mb-1"><?= $k['nama'] ?></h6>
                                    <p class="text-secondary small mb-0 text-truncate" style="max-width: 500px;">"<?= $k['isi_keluhan'] ?>"</p>
                                </div>
                                <div class="col-md-auto text-end">
                                    <span class="status-pill <?= strtolower($k['status']) == 'diproses' ? 'status-diproses' : 'status-selesai' ?>">
                                        <?= strtoupper($k['status']) ?>
                                    </span>
                                    <div class="text-muted mt-1" style="font-size: 0.7rem;"><?= date('d M', strtotime($k['tanggal'])) ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    <?php elseif ($page == 'statistik'): ?>
        <div class="welcome-section">
            <h2 class="fw-800">Visualisasi Data Dusun</h2>
            <p>Fitur grafik statistik akan segera hadir di sini.</p>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>