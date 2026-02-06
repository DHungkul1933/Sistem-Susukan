<?php 

if (isset($_SESSION['role']) && strtolower($_SESSION['role']) === 'admin'): 
?>

<style>
    :root {
        --side-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        --nav-active-bg: #ffffff;
        --nav-active-text: #4f46e5;
        --nav-hover-bg: rgba(255, 255, 255, 0.15);
    }

    .sidebar {
        min-height: 100vh;
        background: var(--side-gradient);
        display: flex;
        flex-direction: column;
        border-right: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        position: fixed;
        width: 260px;
        z-index: 1000;
    }

    .brand-box {
        padding: 2rem 1.5rem;
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
        margin-bottom: 1rem;
    }

    .brand-logo {
        width: 55px;
        height: 55px;
        object-fit: contain;
        filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
        transition: transform 0.3s ease;
    }

    .brand-logo:hover { transform: scale(1.1) rotate(5deg); }
    .sidebar-menu-container { padding: 0 12px; overflow-y: auto; flex-grow: 1; }

    .nav-link {
        color: rgba(255, 255, 255, 0.8) !important;
        padding: 12px 20px !important;
        border-radius: 14px !important;
        margin-bottom: 6px !important;
        font-weight: 500;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        display: flex;
        align-items: center;
        text-decoration: none;
    }

    .nav-link:hover {
        background-color: var(--nav-hover-bg) !important;
        color: white !important;
        transform: translateX(8px);
    }

    .nav-link.active {
        background-color: var(--nav-active-bg) !important;
        color: var(--nav-active-text) !important;
        font-weight: 700 !important;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15) !important;
    }

    .sidebar-footer { padding: 20px; background: rgba(0, 0, 0, 0.1); }

    .btn-logout {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        transition: all 0.3s;
    }

    .btn-logout:hover {
        background: #ef4444;
        border-color: #ef4444;
        color: white;
    }
</style>

<div class="sidebar shadow">
    <div class="brand-box text-center">
        <img src="assets/images/logo.png" alt="Logo" class="brand-logo mb-2" onerror="this.src='https://ui-avatars.com/api/?name=SG&background=fff&color=4f46e5&bold=true';">
        <h6 class="fw-bold mb-0 text-white text-uppercase" style="letter-spacing: 1.5px; font-size: 0.85rem;">Susukan Girang</h6>
        <p class="small text-white-50 mb-0" style="font-size: 0.7rem;">Admin Workspace</p>
    </div>

    <div class="sidebar-menu-container">
        <ul class="nav nav-pills flex-column">
            <?php 
                $currentPage = $_GET['page'] ?? 'dashboard';

                $menus = [
                    ['id' => 'dashboard', 'icon' => 'fas fa-chart-line', 'label' => 'Dashboard'],
                    ['id' => 'informasi', 'icon' => 'fas fa-info-circle', 'label' => 'Informasi Dusun'],
                    ['id' => 'galeri',    'icon' => 'fas fa-images', 'label' => 'Galeri'],
                    ['id' => 'perangkat', 'icon' => 'fas fa-user-shield', 'label' => 'Perangkat'],
                    ['id' => 'kegiatan',  'icon' => 'fas fa-calendar-alt', 'label' => 'Kegiatan'],
                    ['id' => 'penduduk',  'icon' => 'fas fa-id-card', 'label' => 'Penduduk'],
                    ['id' => 'keluhan',   'icon' => 'fas fa-exclamation-triangle', 'label' => 'Keluhan'],
                    ['id' => 'feedback',  'icon' => 'fas fa-star', 'label' => 'Tanggapan'],
                ];

                foreach($menus as $m):
                    $isActive = ($currentPage == $m['id']);
            ?>
            <li class="nav-item">
                <a href="dashboard.php?page=<?= $m['id'] ?>" class="nav-link <?= $isActive ? 'active' : '' ?>">
                    <i class="<?= $m['icon'] ?> me-2"></i> <?= $m['label'] ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="sidebar-footer">
        <div class="d-flex align-items-center mb-3 px-2">
            <div class="flex-shrink-0">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama'] ?? 'Admin') ?>&background=fff&color=4f46e5&bold=true" class="rounded-circle" width="35">
            </div>
            <div class="flex-grow-1 ms-2 overflow-hidden">
                <p class="text-white small fw-bold mb-0 text-truncate"><?= htmlspecialchars($_SESSION['nama'] ?? 'Admin') ?></p>
                <p class="text-white-50 mb-0" style="font-size: 0.65rem;"><?= htmlspecialchars($_SESSION['role'] ?? 'Admin') ?></p>
            </div>
        </div>
        
        <a href="dashboard.php?page=logout" class="btn btn-logout w-100 rounded-pill py-2 fw-bold" onclick="return confirm('Yakin ingin keluar?')">
            <i class="fas fa-power-off me-2"></i> Logout
        </a>
    </div>
</div>

<?php endif; ?>