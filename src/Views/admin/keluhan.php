<?php $filter_kategori = $_GET['filter_kategori'] ?? 'Semua'; ?>

<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.9);
        --status-pending: #ff4b5c;
        --status-proses: #ffb400;
        --status-selesai: #2ec4b6;
    }

    .filter-pills .btn {
        border-radius: 12px;
        padding: 8px 20px;
        font-weight: 600;
        transition: all 0.3s;
        border: none;
        background: #f1f5f9;
        color: #64748b;
    }

    .filter-pills .btn-primary {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    .keluhan-row {
        transition: all 0.2s;
    }

    .keluhan-row:hover {
        background-color: #f8fafc;
    }

    .badge-status {
        padding: 6px 14px;
        font-weight: 700;
        letter-spacing: 0.5px;
        font-size: 0.7rem;
        text-transform: uppercase;
    }

    .badge-pending { background: rgba(255, 75, 92, 0.15); color: #ff4b5c; }
    .badge-proses { background: rgba(255, 180, 0, 0.15); color: #b47b00; }
    .badge-selesai { background: rgba(46, 196, 182, 0.15); color: #239288; }

    .category-tag {
        background: #f1f5f9;
        color: #475569;
        font-weight: 600;
        border: 1px solid #e2e8f0;
    }

    .btn-detail {
        background: white;
        color: #6366f1;
        border: 1.5px solid #6366f1;
        transition: all 0.3s;
    }

    .btn-detail:hover {
        background: #6366f1;
        color: white;
        transform: translateY(-2px);
    }

    .modal-header-custom {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 20px 20px 0 0;
    }
</style>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold text-dark mb-1">Pusat Keluhan Warga</h2>
        <p class="text-muted mb-0">Monitor dan tangani aspirasi masyarakat secara efisien.</p>
    </div>
    <div class="filter-pills d-flex flex-wrap gap-2">
        <?php foreach(['Semua', 'Infrastruktur', 'Keamanan', 'Sosial', 'Lainnya'] as $cat): ?>
            <a href="?page=keluhan&filter_kategori=<?= $cat ?>" 
               class="btn btn-sm <?= $filter_kategori == $cat ? 'btn-primary' : '' ?>">
               <?= $cat ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?php if(isset($_SESSION['msg'])): ?>
    <div class="alert alert-<?= $_SESSION['msg_type'] ?> border-0 shadow-sm mb-4 d-flex align-items-center" style="border-radius: 15px;">
        <i class="fas fa-info-circle me-3"></i>
        <div class="fw-bold small"><?= $_SESSION['msg'] ?></div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
<?php endif; ?>

<div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead style="background: #f8fafc;">
                <tr>
                    <th class="ps-4 py-3 border-0 text-secondary small fw-bold">ID</th>
                    <th class="border-0 text-secondary small fw-bold">PELAPOR</th>
                    <th class="border-0 text-secondary small fw-bold">KATEGORI</th>
                    <th class="border-0 text-secondary small fw-bold">RINGKASAN</th>
                    <th class="border-0 text-secondary small fw-bold">STATUS</th>
                    <th class="border-0 text-secondary small fw-bold text-center">TINDAKAN</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach($keluhanData as $k): 
                    $status_low = strtolower($k['status']);
                    $st_class = ($status_low == 'diproses') ? "badge-proses" : (($status_low == 'selesai') ? "badge-selesai" : "badge-pending");
                ?>
                <tr class="keluhan-row">
                    <td class="ps-4">
                        <span class="text-muted fw-bold">#<?= $no++; ?></span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-soft-primary d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; background: #eef2ff; color: #6366f1;">
                                <i class="fas fa-user small"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-dark small"><?= htmlspecialchars($k['nama']); ?></div>
                                <div class="text-muted" style="font-size: 0.7rem;"><?= date('d M Y', strtotime($k['tanggal'])); ?></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge category-tag rounded-pill px-3"><?= $k['kategori']; ?></span>
                    </td>
                    <td>
                        <p class="mb-0 small text-muted text-truncate" style="max-width:200px;">
                            <?= htmlspecialchars($k['isi_keluhan']); ?>
                        </p>
                    </td>
                    <td>
                        <span class="badge badge-status rounded-pill <?= $st_class; ?>">
                           <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i> <?= $k['status']; ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-detail rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#modalStatus<?= $k['id']; ?>">
                            Detail
                        </button>
                    </td>
                </tr>

                <div class="modal fade" id="modalStatus<?= $k['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                            <form action="dashboard.php?page=keluhan" method="POST">
                                <div class="modal-header modal-header-custom p-4">
                                    <h5 class="fw-bold mb-0">Detail Laporan #<?= $k['id']; ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <input type="hidden" name="id" value="<?= $k['id']; ?>">
                                    <input type="hidden" name="kategori_asal" value="<?= $filter_kategori; ?>">
                                    
                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between mb-2">
                                            <label class="small fw-bold text-uppercase text-muted">Informasi Kontak</label>
                                            <span class="small text-primary fw-bold"><?= htmlspecialchars($k['kontak']); ?></span>
                                        </div>
                                        <div class="bg-light p-3 rounded-4 border-0 shadow-inner">
                                            <p class="mb-0 small text-dark" style="line-height: 1.6;">
                                                <?= nl2br(htmlspecialchars($k['isi_keluhan'])); ?>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="fw-bold small mb-2 text-uppercase">Klasifikasi Bidang</label>
                                            <select name="kategori" class="form-select rounded-3 border-2">
                                                <?php foreach(['Infrastruktur', 'Keamanan', 'Sosial', 'Lainnya'] as $opt): ?>
                                                    <option value="<?= $opt ?>" <?= $k['kategori'] == $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="fw-bold small mb-2 text-uppercase">Update Progress</label>
                                            <select name="status" class="form-select rounded-3 border-2">
                                                <?php foreach(['Pending', 'Diproses', 'Selesai'] as $st): ?>
                                                    <option value="<?= $st ?>" <?= $k['status'] == $st ? 'selected' : '' ?>><?= $st ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 p-4 pt-0">
                                    <button type="submit" name="update_status" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>