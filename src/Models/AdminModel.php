<?php

class AdminModel {
    private $db;

    public function __construct($db_connection) {
        $this->db = $db_connection;
    }

    public function getDbConnection() {
        return $this->db;
    }

    public function countTable($table, $where = "", $params = []) {
        $sql = "SELECT COUNT(*) FROM $table";
        if (!empty($where)) {
            $sql .= " WHERE $where";
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }

    public function getStats() {
        return [
            'total_warga'    => $this->countTable('penduduk'),
            'total_kk'       => $this->countTable('penduduk', "status_keluarga = ?", ['Kepala Keluarga']),
            'keluhan_proses' => $this->countTable('keluhan', "status = ?", ['DIPROSES']),
            'selesai_count'  => $this->countTable('keluhan', "status = ?", ['SELESAI']),
            'kegiatan_bulan' => $this->countTable('kegiatan', "MONTH(tanggal) = MONTH(CURRENT_DATE()) AND YEAR(tanggal) = YEAR(CURRENT_DATE())"),
            'kegiatan'       => $this->countTable('kegiatan'),
            'wilayah'        => $this->db->query("SELECT COUNT(DISTINCT rt, rw) FROM penduduk")->fetchColumn()
        ];
    }

    public function getKeluhanByStatus($status = 'DIPROSES') {
        $stmt = $this->db->prepare("SELECT * FROM keluhan WHERE status = ? ORDER BY tanggal DESC");
        $stmt->execute([$status]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllKeluhan($kategori = 'Semua', $limit = null) {
        if ($kategori != 'Semua') {
            $sql = "SELECT * FROM keluhan WHERE kategori = ? ORDER BY tanggal DESC";
            if ($limit) $sql .= " LIMIT " . (int)$limit;
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$kategori]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $sql = "SELECT * FROM keluhan ORDER BY tanggal DESC";
            if ($limit) $sql .= " LIMIT " . (int)$limit;
            return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    public function updateStatusKeluhan($id, $status) {
        $stmt = $this->db->prepare("UPDATE keluhan SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function getAllFeedback($search = '') {
        $sql = "SELECT f.*, k.judul FROM feedback_kegiatan f JOIN kegiatan k ON f.id_kegiatan = k.id";
        if ($search != '') {
            $stmt = $this->db->prepare($sql . " WHERE k.judul LIKE ? OR f.nama_warga LIKE ? ORDER BY f.tanggal_kirim DESC");
            $stmt->execute(["%$search%", "%$search%"]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return $this->db->query($sql . " ORDER BY f.tanggal_kirim DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteFeedback($id) {
        $stmt = $this->db->prepare("DELETE FROM feedback_kegiatan WHERE id_feedback = ?");
        return $stmt->execute([$id]);
    }

    public function getAllPenduduk($search = '') {
        if ($search != '') {
            $stmt = $this->db->prepare("SELECT * FROM penduduk WHERE nama LIKE ? OR nik LIKE ? ORDER BY nama ASC");
            $stmt->execute(["%$search%", "%$search%"]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return $this->db->query("SELECT * FROM penduduk ORDER BY nama ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addPenduduk($data) {
        $sql = "INSERT INTO penduduk (nik, nama, rt, rw, status_keluarga) VALUES (:nik, :nama, :rt, :rw, :status_keluarga)";
        return $this->db->prepare($sql)->execute($data);
    }

    public function updatePenduduk($data) {
        $allowed = ['nik', 'nama', 'rt', 'rw', 'status_keluarga', 'id'];
        $filtered = array_intersect_key($data, array_flip($allowed));
        $sql = "UPDATE penduduk SET nik = :nik, nama = :nama, rt = :rt, rw = :rw, status_keluarga = :status_keluarga WHERE id = :id";
        return $this->db->prepare($sql)->execute($filtered);
    }

    public function deletePenduduk($id) {
        $stmt = $this->db->prepare("DELETE FROM penduduk WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getAllKegiatan() {
        return $this->db->query("SELECT * FROM kegiatan ORDER BY tanggal DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addKegiatan($judul, $tanggal, $lokasi, $isi, $gambar) {
        $stmt = $this->db->prepare("INSERT INTO kegiatan (judul, tanggal, lokasi, isi, gambar) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$judul, $tanggal, $lokasi, $isi, $gambar]);
    }

    public function getKegiatanById($id) {
        $stmt = $this->db->prepare("SELECT * FROM kegiatan WHERE id = ?");
        $stmt->execute([$id]); 
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function deleteKegiatan($id) {
        $this->db->prepare("DELETE FROM feedback_kegiatan WHERE id_kegiatan = ?")->execute([$id]);
        return $this->db->prepare("DELETE FROM kegiatan WHERE id = ?")->execute([$id]);
    }

    public function getAllGaleri() {
        return $this->db->query("SELECT * FROM galeri_dusun ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addGaleri($judul, $nama_foto) {
        $stmt = $this->db->prepare("INSERT INTO galeri_dusun (judul, nama_foto) VALUES (?, ?)");
        return $stmt->execute([$judul, $nama_foto]);
    }

    public function deleteGaleri($id) {
        $stmt = $this->db->prepare("DELETE FROM galeri_dusun WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getAllPerangkat() {
        return $this->db->query("SELECT * FROM perangkat_dusun ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addPerangkat($jabatan, $nama) {
        $stmt = $this->db->prepare("INSERT INTO perangkat_dusun (jabatan, nama) VALUES (?, ?)");
        return $stmt->execute([$jabatan, $nama]);
    }

    public function updatePerangkat($id, $jabatan, $nama) {
        $stmt = $this->db->prepare("UPDATE perangkat_dusun SET jabatan = ?, nama = ? WHERE id = ?");
        return $stmt->execute([$jabatan, $nama, $id]);
    }

    public function deletePerangkat($id) {
        $stmt = $this->db->prepare("DELETE FROM perangkat_dusun WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getInformasiDusun() {
        return $this->db->query("SELECT * FROM informasi_dusun WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
    }

    public function updateInformasiDusun($data) {
        $keys = ['visi', 'misi', 'deskripsi', 'batas_utara', 'batas_selatan', 'topografi', 'luas_wilayah', 'link_maps', 'foto_kegiatan'];
        
        $params = [];
        foreach ($keys as $key) {
            $params[$key] = $data[$key] ?? '';
        }

        $sql = "UPDATE informasi_dusun SET 
                visi = :visi, 
                misi = :misi, 
                deskripsi = :deskripsi, 
                batas_utara = :batas_utara, 
                batas_selatan = :batas_selatan, 
                topografi = :topografi, 
                luas_wilayah = :luas_wilayah, 
                link_maps = :link_maps, 
                foto_kegiatan = :foto_kegiatan 
                WHERE id = 1";
        
        return $this->db->prepare($sql)->execute($params);
    }
    
    public function getPendudukPerRT() {
        $sql = "SELECT rt, COUNT(*) as jumlah FROM penduduk GROUP BY rt ORDER BY rt ASC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStatsKadus() {
        return [
            'total_warga'    => $this->countTable('penduduk'),
            'kk_count'       => $this->countTable('penduduk', "status_keluarga = ?", ['Kepala Keluarga']),
            'selesai_count'  => $this->countTable('keluhan', "status = ?", ['Selesai']),
            'total_keluhan'  => $this->countTable('keluhan')
        ];
    }

    public function getGenderStats() {
        $sql = "SELECT jenis_kelamin, COUNT(*) as jumlah FROM penduduk GROUP BY jenis_kelamin";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getKeluhanKadus($status = 'semua') {
        if ($status === 'semua') {
            $sql = "SELECT * FROM keluhan WHERE status IN ('DIPROSES', 'SELESAI') ORDER BY tanggal DESC";
            return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $stmt = $this->db->prepare("SELECT * FROM keluhan WHERE status = ? ORDER BY tanggal DESC");
            $stmt->execute([strtoupper($status)]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
}