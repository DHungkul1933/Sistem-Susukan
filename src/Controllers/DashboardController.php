<?php
require_once dirname(__DIR__) . '/Models/DashboardModel.php';

class DashboardController {
    private $model;

    public function __construct($conn) {
        $this->model = new DashboardModel($conn);
    }

    public function render() {
        $tgl_mulai = $_GET['tgl_mulai'] ?? date('Y-m-d', strtotime('-7 days'));
        $tgl_selesai = $_GET['tgl_selesai'] ?? date('Y-m-d');

        $stats = $this->model->getSummaryStats();
        $keluhan = $this->model->getKeluhanData($tgl_mulai, $tgl_selesai);

        $labels_daily = []; $counts_daily = [];
        foreach ($keluhan['daily'] as $row) {
            $labels_daily[] = date('d M', strtotime($row['tgl']));
            $counts_daily[] = (int)$row['jml'];
        }

        $cat_labels = []; $cat_values = [];
        foreach ($keluhan['categories'] as $r) {
            $cat_labels[] = $r['kategori'];
            $cat_values[] = (int)$r['jml'];
        }

        $stat_labels = []; $stat_values = [];
        foreach ($keluhan['statuses'] as $r) {
            $stat_labels[] = $r['status'];
            $stat_values[] = (int)$r['jml'];
        }

        $data = [
            'stats'         => $stats,
            'tgl_mulai'     => $tgl_mulai,
            'tgl_selesai'   => $tgl_selesai,
            'labels_daily'  => $labels_daily,
            'counts_daily'  => $counts_daily,
            'cat_labels'    => $cat_labels,
            'cat_values'    => $cat_values,
            'stat_labels'   => $stat_labels,
            'stat_values'   => $stat_values
        ];

        extract($data);
        $viewPath = dirname(__DIR__) . '/Views/admin/dashboard.php';
        
        if (!file_exists($viewPath)) {
            die("Error: File View tidak ditemukan di: " . $viewPath);
        }

        include $viewPath;
    }
}