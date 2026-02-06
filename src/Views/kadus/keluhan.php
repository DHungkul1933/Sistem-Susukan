<?php
$status_filter = $_GET['status'] ?? 'diproses';
$page = $_GET['page'] ?? 'keluhan';
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    :root {
        --primary: #6366f1;
        --primary-grad: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        --glass-bg: rgba(255, 255, 255, 0.75);
        --glass-border: rgba(255, 255, 255, 0.4);
        --grad-success: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    body {
        background: radial-gradient(circle at top right, #fdf2f8, #f0f9ff);
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #1e293b;
        min-height: 100vh;
    }

    /* --- Navbar Modern --- */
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

    .page-title {
        background: var(--primary-grad);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800;
    }

    .btn-group-modern {
        background: var(--glass-bg);
        padding: 5px;
        border-radius: 16px;
        border: 1px solid var(--glass-border);
    }

    .btn-modern {
        border: none;
        border-radius: 12px !important;
        padding: 10px 24px;
        font-weight: 600;
        color: #64748b;
        transition: 0.3s;
    }

    .btn-modern.active {
        background: var(--primary-grad) !important;
        color: white !important;
    }

    .complaint-card {
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        border-radius: 24px;
        transition: all 0.4s ease;
    }

    .complaint-card:hover { transform: translateY(-8px); }

    .status-badge {
        padding: 6px 14px;
        border-radius: 10px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
    }

    .status-diproses { background: #fff7ed; color: #ea580c; border: 1px solid #ffedd5; }
    .status-selesai { background: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; }
    
    .btn-detail { background: white; color: var(--primary); border: 1px solid #e2e8f0; border-radius: 12px; }
    .btn-detail:hover { background: var(--primary); color: white; }
    
    .btn-finish { background: #ecfdf5; color: #10b981; border: 1px solid #d1fae5; border-radius: 12px; }
    .btn-finish:hover { background: #10b981; color: white; }

    /* CSS Tambahan Modal agar senada */
    .modal-content { border-radius: 24px; border: none; overflow: hidden; }
    .modal-header { background: var(--primary-grad); border: none; padding: 1.25rem 1.5rem; }
    .modal-body { padding: 1.5rem; }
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
                        <div class="nav-icon-box"><i class="fas fa-home-alt"></i></div>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="?page=statistik" class="nav-menu-link <?= ($page == 'statistik') ? 'active' : '' ?>">
                        <div class="nav-icon-box"><i class="fas fa-chart-line"></i></div>
                        Statistik
                    </a>
                </li>
                <li>
                    <a href="?page=keluhan" class="nav-menu-link <?= ($page == 'keluhan') ? 'active' : '' ?>">
                        <div class="nav-icon-box"><i class="fas fa-envelope-open-text"></i></div>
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
    <div class="row align-items-center mb-5 mt-3">
        <div class="col-lg-6">
            <h2 class="page-title mb-1">Pusat Keluhan Warga</h2>
            <p class="text-secondary fw-medium">Susukan Girang • Monitoring Aspirasi Real-time</p>
        </div>
        <div class="col-lg-6 d-flex justify-content-lg-end">
            <div class="btn-group-modern shadow-sm">
                <a href="dashboard.php?page=keluhan&status=diproses" class="btn btn-modern <?= $status_filter == 'diproses' ? 'active' : '' ?>">
                    <i class="fas fa-spinner fa-spin-fast me-2"></i>Berjalan
                </a>
                <a href="dashboard.php?page=keluhan&status=selesai" class="btn btn-modern <?= $status_filter == 'selesai' ? 'active' : '' ?>">
                    <i class="fas fa-check-circle me-2"></i>Selesai
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <?php if (empty($daftar_keluhan)): ?>
            <div class="col-12 text-center py-5">
                <div class="bg-white d-inline-block p-4 rounded-circle shadow-sm mb-4">
                    <img src="https://illustrations.popsy.co/gray/fogg-delivery-service.png" alt="Kosong" style="width: 150px;">
                </div>
                <h4 class="text-dark fw-bold">Belum Ada Laporan</h4>
                <p class="text-muted">Kategori ini masih bersih dari keluhan warga.</p>
            </div>
        <?php else: foreach ($daftar_keluhan as $index => $k): ?>
            <div class="col-xl-4 col-md-6">
                <div class="complaint-card p-4 h-100 shadow-sm">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="d-flex align-items-center">
                            <div class="icon-box me-3">
                                <i class="fas fa-user-circle fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark mb-0"><?= htmlspecialchars($k['nama'] ?? 'Warga'); ?></h6>
                                <small class="text-muted d-block mt-1">
                                    <i class="far fa-calendar-alt me-1"></i> <?= date('d M Y', strtotime($k['tanggal'])); ?>
                                </small>
                            </div>
                        </div>
                        <span class="status-badge status-<?= strtolower($k['status']); ?>">
                            <?= strtoupper($k['status']); ?>
                        </span>
                    </div>
                    <div class="bg-white p-3 rounded-4 mb-4" style="min-height: 80px; border: 1px solid #f1f5f9;">
                        <p class="mb-0 text-secondary small lh-lg">
                            <i class="fas fa-quote-left text-light me-2"></i>
                            <?= (strlen($k['isi_keluhan']) > 100) ? htmlspecialchars(substr($k['isi_keluhan'], 0, 100)) . '...' : htmlspecialchars($k['isi_keluhan']); ?>
                        </p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3"># <?= htmlspecialchars($k['kategori']); ?></span>
                        <div class="d-flex gap-2">
                             <button class="btn btn-detail btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalKeluhan<?= $index ?>"><i class="fas fa-eye"></i></button>
                             <?php if (strtoupper($k['status']) === 'DIPROSES'): ?>
                                <a href="dashboard.php?page=update_status_keluhan&id=<?= $k['id'] ?>&status=SELESAI&status_filter=<?= $status_filter ?>" class="btn btn-finish btn-sm px-3" onclick="return confirm('Selesaikan?')"><i class="fas fa-check"></i></a>
                             <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalKeluhan<?= $index ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title text-white fw-bold"><i class="fas fa-file-alt me-2"></i>Detail Laporan</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-4">
                                <label class="text-muted small fw-bold text-uppercase mb-1 d-block">Isi Keluhan Lengkap</label>
                                <div class="bg-light p-3 rounded-4 border">
                                    <p class="mb-0 text-dark small lh-lg" style="white-space: pre-line;"><?= htmlspecialchars($k['isi_keluhan']); ?></p>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="text-muted small fw-bold text-uppercase mb-1 d-block">Nama Warga</label>
                                    <p class="fw-bold text-dark mb-0"><?= htmlspecialchars($k['nama'] ?? 'Anonim'); ?></p>
                                </div>
                                <div class="col-6">
                                    <label class="text-muted small fw-bold text-uppercase mb-1 d-block">Kategori</label>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill"># <?= htmlspecialchars($k['kategori']); ?></span>
                                </div>
                                <div class="col-6">
                                    <label class="text-muted small fw-bold text-uppercase mb-1 d-block">Tanggal Lapor</label>
                                    <p class="text-dark small mb-0"><?= date('d F Y', strtotime($k['tanggal'])); ?></p>
                                </div>
                                <div class="col-6">
                                    <label class="text-muted small fw-bold text-uppercase mb-1 d-block">Status</label>
                                    <span class="status-badge status-<?= strtolower($k['status']); ?> d-inline-block mt-1"><?= $k['status']; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                            <?php if (strtoupper($k['status']) === 'DIPROSES'): ?>
                                <a href="dashboard.php?page=update_status_keluhan&id=<?= $k['id'] ?>&status=SELESAI&status_filter=<?= $status_filter ?>" class="btn btn-primary rounded-pill px-4" style="background: var(--primary-grad); border: none;">Tandai Selesai</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; endif; ?>
    </div>
</div>

<script>
    // Inisialisasi modal agar tidak conflict
    document.addEventListener('DOMContentLoaded', function() {
        var modals = [].slice.call(document.querySelectorAll('.modal'));
        modals.map(function (modalEl) {
            return new bootstrap.Modal(modalEl);
        });
    });
</script>