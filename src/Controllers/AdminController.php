<?php

require_once __DIR__ . '/DashboardController.php';

class AdminController {
    private $model;

    public function __construct($model) {
        $this->model = $model;
        if (session_status() === PHP_SESSION_NONE) session_start();
    }

    /**
     * 1. HALAMAN DASHBOARD
     * Mengarahkan ke view kadus jika role adalah kepala_dusun
     */
    public function index() {
        $this->checkAuth();
        $role = $this->getRole();

        if ($role === 'kepala_dusun') {
            $stats = $this->model->getStats();
            // Default Kadus: Menampilkan yang perlu diproses segera
            $daftar_keluhan = $this->model->getKeluhanByStatus('DIPROSES');
            $page = 'dashboard';
            include __DIR__ . '/../Views/kadus/index.php';
        } else {
            $dashboard = new DashboardController($this->model->getDbConnection());
            $dashboard->render();
        }
    }

    /**
     * 2. HALAMAN STATISTIK (KHUSUS KADUS)
     */
    public function statistik() {
        $this->checkAuth();
        
        $stats = $this->model->getStatsKadus();
        $dataRT = $this->model->getPendudukPerRT();
        $dataGender = $this->model->getGenderStats(); 
        
        $page = 'statistik';
        include __DIR__ . '/../Views/kadus/statistik.php';
    }

    /**
     * 3. HALAMAN KELUHAN 
     */
    public function keluhan() {
        $this->checkAuth();
        $role = $this->getRole();

        if (($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) || (isset($_GET['page']) && $_GET['page'] === 'update_status_keluhan')) {
            
            $id = $_POST['id'] ?? $_GET['id'] ?? null;
            $status = $_POST['status'] ?? $_GET['status'] ?? 'SELESAI'; 
            
            if ($id && $this->model->updateStatusKeluhan($id, strtoupper($status))) {
                $this->setFlash("Keluhan #$id berhasil diperbarui menjadi " . strtoupper($status) . "!", "success");
            } else {
                $this->setFlash("Gagal memperbarui status keluhan. ID tidak valid.", "danger");
            }
            $current_filter = $_GET['status'] ?? 'diproses';
            header("Location: dashboard.php?page=keluhan&status=" . $current_filter);
            exit();
        }

        $page = 'keluhan';
        
        if ($role === 'kepala_dusun') {
            $status_filter = $_GET['status'] ?? 'diproses'; 
            
            $daftar_keluhan = $this->model->getKeluhanKadus($status_filter);

            include __DIR__ . '/../Views/kadus/keluhan.php';
        } else {
            $filter = $_GET['filter_kategori'] ?? 'Semua';
            $keluhanData = $this->model->getAllKeluhan($filter);
            include __DIR__ . '/../Views/admin/keluhan.php';
        }
    }

    public function penduduk() {
        $this->checkAuth();
        $this->restrictTo('admin');

        if (isset($_POST['tambah_warga'])) {
            $data = [
                'nik' => $_POST['nik'], 
                'nama' => $_POST['nama'], 
                'rt' => $_POST['rt'], 
                'rw' => $_POST['rw'], 
                'status_keluarga' => $_POST['status_keluarga']
            ];
            if ($this->model->addPenduduk($data)) { 
                $this->setFlash("Warga berhasil ditambahkan!", "success"); 
            } else { 
                $this->setFlash("Gagal! NIK sudah terdaftar.", "danger"); 
            }
            header("Location: dashboard.php?page=penduduk"); exit();
        }

        if (isset($_POST['ubah_warga'])) {
            $this->model->updatePenduduk($_POST);
            $this->setFlash("Data warga diperbarui!", "warning");
            header("Location: dashboard.php?page=penduduk"); exit();
        }

        if (isset($_GET['action']) && $_GET['action'] == 'delete_penduduk') {
            $this->model->deletePenduduk($_GET['id']);
            $this->setFlash("Data penduduk dihapus!", "danger");
            header("Location: dashboard.php?page=penduduk"); exit();
        }

        $pendudukData = $this->model->getAllPenduduk($_GET['search'] ?? '');
        include __DIR__ . '/../Views/admin/penduduk.php';
    }

    /**
     * 5. KEGIATAN 
     */
    public function kegiatan() {
        $this->checkAuth();
        $this->restrictTo('admin');

        if (isset($_POST['simpan_kegiatan'])) {
            $nama_gambar = null;
            if (!empty($_FILES['gambar']['name'])) {
                $nama_gambar = time() . "_" . $_FILES['gambar']['name'];
                move_uploaded_file($_FILES['gambar']['tmp_name'], "assets/images/kegiatan/" . $nama_gambar);
            }
            $this->model->addKegiatan($_POST['judul'], $_POST['tanggal'], $_POST['lokasi'], $_POST['isi'], $nama_gambar);
            $this->setFlash("Kegiatan berhasil dipublikasikan!", "success");
            header("Location: dashboard.php?page=kegiatan"); exit();
        }

        if (isset($_GET['action']) && $_GET['action'] == 'delete_kegiatan') {
            $id = $_GET['id_hapus'] ?? $_GET['id'];
            $kegiatan = $this->model->getKegiatanById($id);
            if ($kegiatan && $kegiatan['gambar']) @unlink("assets/images/kegiatan/" . $kegiatan['gambar']);
            $this->model->deleteKegiatan($id);
            $this->setFlash("Kegiatan dihapus!", "danger");
            header("Location: dashboard.php?page=kegiatan"); exit();
        }

        $kegiatanData = $this->model->getAllKegiatan();
        include __DIR__ . '/../Views/admin/kegiatan.php';
    }

    /**
     * 6. FEEDBACK
     */
    public function feedback() {
        $this->checkAuth();
        $this->restrictTo('admin');
        if (isset($_GET['action']) && $_GET['action'] == 'delete_feedback') {
            $this->model->deleteFeedback($_GET['id']);
            $this->setFlash("Tanggapan dihapus!", "warning");
            header("Location: dashboard.php?page=feedback"); exit();
        }
        $feedbackData = $this->model->getAllFeedback($_GET['search'] ?? '');
        include __DIR__ . '/../Views/admin/feedback.php';
    }

    /**
     * 7. GALERI 
     */
    public function galeri() {
        $this->checkAuth();
        $this->restrictTo('admin');
        if (isset($_POST['tambah_galeri'])) {
            $nama_baru = time() . "_" . $_FILES['foto']['name'];
            if (move_uploaded_file($_FILES['foto']['tmp_name'], "assets/images/kegiatan/" . $nama_baru)) {
                $this->model->addGaleri($_POST['judul'], $nama_baru);
                $this->setFlash("Foto ditambahkan!", "success");
            }
            header("Location: dashboard.php?page=galeri"); exit();
        }
        $galeriData = $this->model->getAllGaleri();
        include __DIR__ . '/../Views/admin/galeri.php';
    }

    /**
     * 8. PERANGKAT 
     */
    public function perangkat() {
        $this->checkAuth();
        $this->restrictTo('admin');

        if (isset($_GET['action']) && $_GET['action'] == 'delete_perangkat') {
            $id = $_GET['id'];
            $stmt = $this->model->getDbConnection()->prepare("DELETE FROM perangkat_dusun WHERE id = ?");
            if ($stmt->execute([$id])) {
                $this->setFlash("Data perangkat berhasil dihapus!", "danger");
            }
            header("Location: dashboard.php?page=perangkat"); 
            exit();
        }

        if (isset($_POST['tambah_perangkat'])) {
            $this->model->addPerangkat($_POST['jabatan'], $_POST['nama']);
            $this->setFlash("Perangkat ditambahkan!", "success");
            header("Location: dashboard.php?page=perangkat"); 
            exit();
        }

        if (isset($_POST['ubah_perangkat'])) {
            $id = $_POST['id'];
            $jabatan = $_POST['jabatan'];
            $nama = $_POST['nama'];
            
            $stmt = $this->model->getDbConnection()->prepare("UPDATE perangkat_dusun SET jabatan = ?, nama = ? WHERE id = ?");
            if ($stmt->execute([$jabatan, $nama, $id])) {
                $this->setFlash("Data perangkat diperbarui!", "success");
            } else {
                $this->setFlash("Gagal memperbarui data!", "danger");
            }
            header("Location: dashboard.php?page=perangkat"); 
            exit();
        }

        $perangkatData = $this->model->getAllPerangkat();
        include __DIR__ . '/../Views/admin/perangkat.php';
    }

    /**
     * 9. INFORMASI DUSUN 
     */
    public function informasi() {
        $this->checkAuth();
        $this->restrictTo('admin');

        if (isset($_POST['update_informasi'])) {
            $data = $_POST;
            if (!empty($_FILES['foto_kegiatan']['name'])) {
                $nama_file = time() . "_" . $_FILES['foto_kegiatan']['name'];
                $target = "assets/images/kegiatan/" . $nama_file;
                if (!is_dir('assets/images/kegiatan/')) mkdir('assets/images/kegiatan/', 0777, true);

                if (move_uploaded_file($_FILES['foto_kegiatan']['tmp_name'], $target)) {
                    $data['foto_kegiatan'] = $nama_file;
                    if (!empty($_POST['foto_lama'])) @unlink("assets/images/kegiatan/" . $_POST['foto_lama']);
                }
            } else {
                $data['foto_kegiatan'] = $_POST['foto_lama'] ?? '';
            }

            if ($this->model->updateInformasiDusun($data)) {
                $this->setFlash("Informasi dusun berhasil diperbarui!", "success");
            }
            header("Location: dashboard.php?page=informasi"); 
            exit();
        }

        $info = $this->model->getInformasiDusun();
        include __DIR__ . '/../Views/admin/informasi.php';
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        header("Location: login.php");
        exit();
    }

    private function checkAuth() {
        if (!isset($_SESSION['admin_id'])) {
            header("Location: login.php");
            exit();
        }
    }

    private function getRole() {
        return isset($_SESSION['role']) ? strtolower(trim($_SESSION['role'])) : 'admin';
    }

    private function restrictTo($targetRole) {
        if ($this->getRole() !== strtolower($targetRole)) {
            $this->setFlash("Akses ditolak! Menu ini hanya untuk Administrator.", "danger");
            header("Location: dashboard.php?page=dashboard");
            exit();
        }
    }

    private function setFlash($msg, $type) {
        $_SESSION['msg'] = $msg;
        $_SESSION['msg_type'] = $type;
    }
}