<?php

ob_start();
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../src/config/connection.php';
require_once '../src/Models/AdminModel.php';
require_once '../src/Controllers/AdminController.php';


$adminModel = new AdminModel($conn);
$adminController = new AdminController($adminModel);


$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$role = isset($_SESSION['role']) ? strtolower(trim($_SESSION['role'])) : '';

// 4. Logika Logout
if ($page == 'logout') {
    $adminController->logout();
    exit();
}

include '../src/Views/layout/header.php'; 

if ($role === 'admin') {
    include '../src/Views/layout/sidebar.php'; 
}

$content_class = ($role === 'admin') ? 'main-content-sidebar' : 'main-content-full';
?>

<style>
    .main-content-sidebar { margin-left: 260px; transition: all 0.3s ease; min-height: 100vh; background-color: #f8f9fa; padding-top: 20px; }
    .main-content-full { margin-left: 0 !important; width: 100%; min-height: 100vh; background-color: #f8f9fa; }
    @media (max-width: 992px) { .main-content-sidebar { margin-left: 0; } }
    
    /* Alert Style untuk Flash Message */
    .floating-alert { position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
</style>

<?php if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-<?= $_SESSION['msg_type']; ?> alert-dismissible fade show floating-alert" role="alert">
        <i class="fas <?= $_SESSION['msg_type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?> me-2"></i>
        <?= $_SESSION['msg']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
<?php endif; ?>

<div class="<?= $content_class; ?>">
    <div class="container-fluid py-4">
        <?php
        
        // Map halaman khusus yang diarahkan ke fungsi tertentu
        if ($page === 'update_status_keluhan') {
            $target_method = 'keluhan';
        } else {
            $target_method = $page;
        }

        if (method_exists($adminController, $target_method)) {
            // Daftar akses untuk Kepala Dusun
            $halaman_kadus = ['dashboard', 'keluhan', 'statistik', 'update_status_keluhan'];

            if ($role === 'admin') {
                $adminController->$target_method();
            } else if ($role === 'kepala_dusun') {
                if (in_array($page, $halaman_kadus)) {
                    $adminController->$target_method();
                } else {
                    $adminController->index();
                }
            } else {
                header("Location: login.php");
                exit();
            }
        } else {
            $adminController->index();
        }
        ?>
    </div>
</div>

<?php 
include '../src/Views/layout/footer.php'; 
ob_end_flush();
?>