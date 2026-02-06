<?php
require_once __DIR__ . '/../../Models/Api/InformasiApiModel.php';

class InformasiApiController {
    private $model;

    public function __construct($conn) {
        $this->model = new InformasiApiModel($conn);
    }

    public function submitKeluhan() {
        try {
            $data = [
                'nama'        => $_POST['nama'] ?? '',
                'kontak'      => $_POST['kontak'] ?? '',
                'kategori'    => $_POST['kategori'] ?? '',
                'lokasi'      => $_POST['lokasi'] ?? '',
                'isi_keluhan' => $_POST['isi_keluhan'] ?? ''
            ];

            foreach ($data as $key => $value) {
                if (empty($value)) {
                    return ['status' => 'error', 'message' => "Kolom $key tidak boleh kosong"];
                }
            }

            $result = $this->model->saveKeluhan($data);

            return [
                'status'  => $result ? 'success' : 'error',
                'message' => $result ? 'Laporan Anda berhasil dikirim' : 'Gagal menyimpan ke database'
            ];
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function getAspirasiTerbaru() {
        try {
            $data = $this->model->getKeluhanTerbaru(1000000);
            foreach ($data as &$row) {
                $row['tanggal_formatted'] = date('d M Y', strtotime($row['tanggal']));
            }
            return ['status' => 'success', 'data' => $data];
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function getKeluhanTerbaru() {
        return $this->getAspirasiTerbaru();
    }

    public function getDetailKegiatan($id) {
        try {
            $kegiatan = $this->model->getKegiatanById($id);
            
            if (!$kegiatan) {
                return ['status' => 'error', 'message' => 'Kegiatan tidak ditemukan'];
            }

            $kegiatan['tanggal_formatted'] = date('d F Y', strtotime($kegiatan['tanggal']));
            $feedback = $this->model->getFeedbackByKegiatan($id);
            
            foreach ($feedback as &$f) {
                $f['tanggal_formatted'] = date('d/m/Y H:i', strtotime($f['tanggal_kirim']));
            }

            return [
                'status' => 'success',
                'data' => [
                    'kegiatan' => $kegiatan,
                    'feedback' => $feedback
                ]
            ];
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function saveFeedback() {
        try {
            $id_kegiatan = $_POST['id_kegiatan'] ?? null;
            $nama = $_POST['nama_warga'] ?? '';
            $isi = $_POST['isi_feedback'] ?? '';

            if (!$id_kegiatan || empty($nama) || empty($isi)) {
                return ['status' => 'error', 'message' => 'Lengkapi nama dan komentar Anda'];
            }

            $result = $this->model->saveFeedback($id_kegiatan, $nama, $isi);
            
            return [
                'status' => $result ? 'success' : 'error',
                'message' => $result ? 'Komentar berhasil dikirim' : 'Gagal menyimpan komentar'
            ];
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function getHomeSummary() {
        try {
            return [
                'status' => 'success',
                'data' => [
                    'stats' => $this->model->getHomeStats(),
                    'perangkat' => $this->model->getPerangkatDusun()
                ]
            ];
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    
    public function getKegiatanBeranda($page = 1) {
        try {
            $limit = 5;
            $offset = ($page - 1) * $limit;
            $items = $this->model->getKegiatanPaginated($limit, $offset);
            $total = $this->model->getTotalKegiatan();

            return [
                'status' => 'success',
                'data' => $items,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => ceil($total / $limit),
                    'total_items' => $total
                ]
            ];
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function getGaleri($page = 1, $limit = 6) {
        try {
            $offset = ($page - 1) * $limit;
            $items = $this->model->getGaleriPaginated($limit, $offset);
            $total = $this->model->getTotalGaleri();

            return [
                'status' => 'success',
                'data' => $items,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => ceil($total / $limit),
                    'total_items' => $total
                ]
            ];
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
    
    public function getProfil() {
        try {
            $data = $this->model->getProfil();
            return ['status' => 'success', 'data' => $data];
        } catch (Exception $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}