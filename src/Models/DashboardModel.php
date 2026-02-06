<?php

class DashboardModel {
    private $db;

    public function __construct($conn) {
        $this->db = $conn;
    }

    public function getSummaryStats() {
        try {
            $sql_penduduk = "SELECT COUNT(*) FROM penduduk";
            $res_penduduk = $this->db->query($sql_penduduk)->fetchColumn();

            $sql_kegiatan = "SELECT COUNT(*) FROM kegiatan";
            $res_kegiatan = $this->db->query($sql_kegiatan)->fetchColumn();

            $sql_kk = "SELECT COUNT(*) FROM penduduk WHERE status_keluarga = 'Kepala Keluarga'";
            $res_kk = $this->db->query($sql_kk)->fetchColumn();

            $sql_wilayah = "SELECT COUNT(DISTINCT rt) FROM penduduk";
            $res_wilayah = $this->db->query($sql_wilayah)->fetchColumn();

            return [
                'penduduk' => $res_penduduk ?: 0,
                'kegiatan' => $res_kegiatan ?: 0,
                'kk'       => $res_kk ?: 0,
                'wilayah'  => $res_wilayah ?: 0
            ];
        } catch (PDOException $e) {
            return [
                'penduduk' => 0, 'kegiatan' => 0, 'kk' => 0, 'wilayah' => 0
            ];
        }
    }

    public function getKeluhanData($start, $end) {
        $sql_daily = "SELECT DATE(tanggal) as tgl, COUNT(*) as jml FROM keluhan 
                      WHERE DATE(tanggal) BETWEEN ? AND ? 
                      GROUP BY DATE(tanggal) ORDER BY tanggal ASC";
        $stmt1 = $this->db->prepare($sql_daily);
        $stmt1->execute([$start, $end]);

        $sql_cat = "SELECT kategori, COUNT(*) as jml FROM keluhan 
                    WHERE DATE(tanggal) BETWEEN ? AND ? GROUP BY kategori";
        $stmt2 = $this->db->prepare($sql_cat);
        $stmt2->execute([$start, $end]);

        $sql_stat = "SELECT status, COUNT(*) as jml FROM keluhan 
                     WHERE DATE(tanggal) BETWEEN ? AND ? GROUP BY status";
        $stmt3 = $this->db->prepare($sql_stat);
        $stmt3->execute([$start, $end]);

        return [
            'daily' => $stmt1->fetchAll(PDO::FETCH_ASSOC),
            'categories' => $stmt2->fetchAll(PDO::FETCH_ASSOC),
            'statuses' => $stmt3->fetchAll(PDO::FETCH_ASSOC)
        ];
    }
}