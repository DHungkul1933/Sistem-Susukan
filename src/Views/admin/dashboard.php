<?php

$tgl_mulai = $tgl_mulai ?? date('Y-m-d', strtotime('-7 days'));
$tgl_selesai = $tgl_selesai ?? date('Y-m-d');
?>

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --primary-grad: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        --success-grad: linear-gradient(135deg, #10b981 0%, #3b82f6 100%);
        --warning-grad: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
        --info-grad: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
    }

    .stat-card {
        transition: all 0.3s cubic-bezier(.25,.8,.25,1);
        border: 1px solid rgba(0,0,0,0.03) !important;
        overflow: hidden;
        position: relative;
        border-radius: 20px !important;
    }

    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }

    .stat-icon {
        position: relative;
        z-index: 1;
        transition: transform 0.3s ease;
        width: 50px; 
        height: 50px; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        border-radius: 14px;
    }

    .card-title-modern {
        font-family: 'Inter', sans-serif;
        letter-spacing: -0.5px;
    }

    .bg-gradient-primary { background: var(--primary-grad); }
    .bg-gradient-success { background: var(--success-grad); }
    .bg-gradient-warning { background: var(--warning-grad); }
    .bg-gradient-info { background: var(--info-grad); }

    .chart-container {
        background: linear-gradient(to bottom, #ffffff, #f8fafc);
        border-radius: 24px;
    }
    
    .empty-state-chart {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        z-index: 10;
        display: none;
    }
</style>

<div class="d-md-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-dark card-title-modern">Ringkasan Dusun</h2>
        <p class="text-muted mb-0">Selamat datang kembali, <span class="badge bg-light text-primary border px-3 py-2 rounded-pill shadow-sm"><?= $_SESSION['nama'] ?? 'Admin'; ?></span></p>
    </div>
    
    <div class="mt-3 mt-md-0">
        <form method="GET" class="d-flex gap-2">
            <input type="hidden" name="page" value="dashboard">
            <div class="input-group input-group-sm shadow-sm rounded-pill overflow-hidden border bg-white">
                <input type="date" name="tgl_mulai" class="form-control border-0 px-3" value="<?= $tgl_mulai; ?>">
                <span class="input-group-text bg-white border-0 text-muted small">s/d</span>
                <input type="date" name="tgl_selesai" class="form-control border-0 px-3" value="<?= $tgl_selesai; ?>">
                <button type="submit" class="btn btn-primary border-0 px-3 fw-bold">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card border-0 shadow-sm p-4 h-100">
            <div class="stat-icon bg-gradient-primary shadow text-white mb-3">
                <i class="fas fa-users fa-lg"></i>
            </div>
            <h6 class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 1px;">Total Penduduk</h6>
            <h2 class="fw-bold mb-0 text-dark"><?= number_format($stats['penduduk'] ?? 0); ?></h2>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card border-0 shadow-sm p-4 h-100">
            <div class="stat-icon bg-gradient-success shadow text-white mb-3">
                <i class="fas fa-calendar-check fa-lg"></i>
            </div>
            <h6 class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 1px;">Total Kegiatan</h6>
            <h2 class="fw-bold mb-0 text-dark"><?= number_format($stats['kegiatan'] ?? 0); ?></h2>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card stat-card border-0 shadow-sm p-4 h-100">
            <div class="stat-icon bg-gradient-warning shadow text-white mb-3">
                <i class="fas fa-id-card fa-lg"></i>
            </div>
            <h6 class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 1px;">Kepala Keluarga</h6>
            <h2 class="fw-bold mb-0 text-dark"><?= number_format($stats['kk'] ?? 0); ?></h2>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card stat-card border-0 shadow-sm p-4 h-100">
            <div class="stat-icon bg-gradient-info shadow text-white mb-3">
                <i class="fas fa-map-marked-alt fa-lg"></i>
            </div>
            <h6 class="text-muted small fw-bold text-uppercase mb-1" style="letter-spacing: 1px;">RT/RW Aktif</h6>
            <h2 class="fw-bold mb-0 text-dark"><?= $stats['wilayah'] ?? 0; ?></h2>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-12">
        <div class="card chart-container border-0 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-1 card-title-modern">Aktivitas Laporan Keluhan</h5>
                <button id="btnExportExcel" class="btn btn-light btn-sm rounded-pill px-3 shadow-sm border">
                    <i class="fas fa-file-excel me-1 text-success"></i> Export Excel
                </button>
            </div>
            <div style="height: 380px; position: relative;">
                <div id="noDataDaily" class="empty-state-chart text-muted">
                    <i class="fas fa-chart-line fa-3x mb-2 opacity-25"></i>
                    <p>Tidak ada data keluhan pada periode ini</p>
                </div>
                <canvas id="dailyTrendChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4 g-4">
    <div class="col-md-7">
        <div class="card chart-container border-0 shadow-sm p-4">
            <h6 class="fw-bold mb-3 card-title-modern text-muted text-uppercase small">Keluhan per Kategori</h6>
            <div style="height: 300px; position: relative;">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card chart-container border-0 shadow-sm p-4">
            <h6 class="fw-bold mb-3 card-title-modern text-muted text-uppercase small">Status Penyelesaian</h6>
            <div style="height: 300px; position: relative;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dataDailyLabels = <?= json_encode($labels_daily ?? []); ?>;
    const dataDailyCounts = <?= json_encode($counts_daily ?? []); ?>;
    const dataCatLabels = <?= json_encode($cat_labels ?? []); ?>;
    const dataCatValues = <?= json_encode($cat_values ?? []); ?>;
    const dataStatLabels = <?= json_encode($stat_labels ?? []); ?>;
    const dataStatValues = <?= json_encode($stat_values ?? []); ?>;

    if (dataDailyLabels.length === 0) {
        document.getElementById('noDataDaily').style.display = 'block';
    }

    // 1. GRAFIK TREN HARIAN
    const ctxDaily = document.getElementById('dailyTrendChart').getContext('2d');
    const gradDaily = ctxDaily.createLinearGradient(0, 0, 0, 400);
    gradDaily.addColorStop(0, 'rgba(99, 102, 241, 1)');
    gradDaily.addColorStop(1, 'rgba(168, 85, 247, 0.8)');

    new Chart(ctxDaily, {
        type: 'bar',
        data: {
            labels: dataDailyLabels,
            datasets: [{
                label: 'Jumlah Keluhan',
                data: dataDailyCounts,
                backgroundColor: gradDaily,
                borderRadius: 10,
                barPercentage: 0.5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { display: false },
                tooltip: { backgroundColor: '#1e293b', padding: 12 }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1, color: '#94a3b8' } },
                x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
            }
        }
    });

    // 2. GRAFIK KATEGORI
    new Chart(document.getElementById('categoryChart'), {
        type: 'bar',
        data: {
            labels: dataCatLabels,
            datasets: [{ 
                data: dataCatValues, 
                backgroundColor: '#6366f1', 
                borderRadius: 8,
                barThickness: 20
            }]
        },
        options: { 
            indexAxis: 'y',
            responsive: true, 
            maintainAspectRatio: false, 
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });

    // 3. GRAFIK STATUS
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: dataStatLabels,
            datasets: [{ 
                data: dataStatValues, 
                backgroundColor: ['#ef4444', '#f59e0b', '#10b981', '#3b82f6'], 
                borderWidth: 0,
                hoverOffset: 15
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false, 
            cutout: '75%',
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, padding: 25, font: { size: 12 } } }
            }
        }
    });

    // 4. EXPORT EXCEL
    document.getElementById('btnExportExcel').addEventListener('click', function() {
        if(dataDailyLabels.length === 0) {
            alert('Tidak ada data untuk di-export');
            return;
        }

        const dataExcel = [
            ["LAPORAN AKTIVITAS DUSUN"],
            ["Periode:", "<?= $tgl_mulai ?> sampai <?= $tgl_selesai ?>"],
            [],
            ["No", "Tanggal", "Jumlah Keluhan"]
        ];
        
        dataDailyLabels.forEach((l, i) => dataExcel.push([i + 1, l, dataDailyCounts[i]]));

        const ws = XLSX.utils.aoa_to_sheet(dataExcel);
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Laporan");
        XLSX.writeFile(wb, "Laporan_Dusun_<?= date('Ymd') ?>.xlsx");
    });
});
</script>