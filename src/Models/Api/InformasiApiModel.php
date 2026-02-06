    <?php

    class InformasiApiModel {
        private $db;

        public function __construct($conn) {
            $this->db = $conn;
        }

        public function saveKeluhan($data) {
            $stmt = $this->db->prepare("INSERT INTO keluhan (nama, lokasi, kontak, kategori, isi_keluhan, tanggal, status) 
                                        VALUES (:nama, :lokasi, :kontak, :kategori, :isi, NOW(), 'Pending')");
            
            $stmt->bindValue(':nama', $data['nama']);
            $stmt->bindValue(':lokasi', $data['lokasi']);
            $stmt->bindValue(':kontak', $data['kontak']);
            $stmt->bindValue(':kategori', $data['kategori']);
            $stmt->bindValue(':isi', $data['isi_keluhan']);
            
            return $stmt->execute();
        }

        public function searchKeluhanByKontak($kontak) {
            $stmt = $this->db->prepare("SELECT kategori, tanggal, status, isi_keluhan 
                                        FROM keluhan 
                                        WHERE kontak = :kontak 
                                        ORDER BY tanggal DESC");
            $stmt->bindValue(':kontak', $kontak);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getKeluhanTerbaru($limit = 5) {
            $stmt = $this->db->prepare("SELECT nama, isi_keluhan, status, tanggal 
                                        FROM keluhan 
                                        ORDER BY tanggal DESC LIMIT :limit");
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function updateStatusKeluhan($id, $status) {
            $stmt = $this->db->prepare("UPDATE keluhan SET status = :status WHERE id = :id");
            $stmt->bindValue(':status', $status);
            $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
            return $stmt->execute();
        }

        public function getStatistikKategori() {
            $stmt = $this->db->query("SELECT kategori, COUNT(*) as total FROM keluhan GROUP BY kategori");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getKegiatanById($id) {
            $stmt = $this->db->prepare("SELECT id, judul, tanggal, lokasi, isi, gambar FROM kegiatan WHERE id = :id");
            $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function getFeedbackByKegiatan($id_kegiatan) {
            $stmt = $this->db->prepare("SELECT nama_warga, isi_feedback, tanggal_kirim 
                                        FROM feedback_kegiatan 
                                        WHERE id_kegiatan = :id 
                                        ORDER BY tanggal_kirim DESC");
            $stmt->bindValue(':id', (int)$id_kegiatan, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function saveFeedback($id_kegiatan, $nama, $isi) {
            $stmt = $this->db->prepare("INSERT INTO feedback_kegiatan (id_kegiatan, nama_warga, isi_feedback, tanggal_kirim) 
                                        VALUES (:id, :nama, :isi, NOW())");
            $stmt->bindValue(':id', (int)$id_kegiatan, PDO::PARAM_INT);
            $stmt->bindValue(':nama', $nama);
            $stmt->bindValue(':isi', $isi);
            return $stmt->execute();
        }

        public function getHomeStats() {
            return [
                'total_kegiatan' => (int)$this->db->query("SELECT COUNT(*) FROM kegiatan")->fetchColumn(),
                'total_penduduk' => (int)$this->db->query("SELECT COUNT(*) FROM penduduk")->fetchColumn(),
                'total_kk'       => (int)$this->db->query("SELECT COUNT(id) FROM penduduk")->fetchColumn(),
                'total_rw'       => 2,
                'total_rt'       => 8 
            ];
        }

        public function getPerangkatDusun() {
            $stmt = $this->db->query("SELECT nama, jabatan FROM perangkat_dusun ORDER BY id ASC");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getKegiatanPaginated($limit, $offset) {
            $sql = "SELECT id, judul, tanggal, lokasi FROM kegiatan ORDER BY tanggal DESC LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getTotalKegiatan() {
            return (int)$this->db->query("SELECT COUNT(*) FROM kegiatan")->fetchColumn();
        }

        public function getProfil() {
            $stmt = $this->db->query("SELECT * FROM informasi_dusun LIMIT 1");
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function getGaleriPaginated($limit, $offset) {
            $sql = "SELECT id, judul, nama_foto FROM galeri_dusun ORDER BY id DESC LIMIT :limit OFFSET :offset";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getTotalGaleri() {
            return (int)$this->db->query("SELECT COUNT(*) FROM galeri_dusun")->fetchColumn();
        }
    }