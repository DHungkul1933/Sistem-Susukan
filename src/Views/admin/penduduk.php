<style>
    :root {
        --primary-emerald: #10b981;
        --secondary-emerald: #059669;
        --soft-bg: #f8fafc;
    }

    .card-custom {
        border-radius: 20px;
        transition: all 0.3s ease;
    }

    .search-card {
        background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
        border: 1px solid #dcfce7 !important;
    }

    .table thead {
        background: #f1f5f9;
    }

    .table thead th {
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        padding: 15px;
        color: #64748b;
        border: none;
    }

    .nik-code {
        background: #eef2ff;
        color: #4f46e5;
        padding: 4px 8px;
        border-radius: 6px;
        font-family: 'Monaco', 'Consolas', monospace;
        font-size: 0.85rem;
    }

    .btn-action {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 2px;
        transition: all 0.2s;
    }

    .btn-action:hover {
        transform: translateY(-2px);
    }

    .status-badge-kk {
        background: rgba(16, 185, 129, 0.1);
        color: #047857;
        font-weight: 600;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .status-badge-member {
        background: #f1f5f9;
        color: #475569;
        font-weight: 500;
        border: 1px solid #e2e8f0;
    }

    .modal-content {
        border-radius: 25px;
        overflow: hidden;
    }

    .form-floating > .form-control:focus {
        border-color: var(--primary-emerald);
        box-shadow: 0 0 0 0.25 red rgba(16, 185, 129, 0.1);
    }
</style>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold text-dark mb-1">Database Kependudukan</h2>
        <p class="text-muted mb-0"><i class="fas fa-map-marker-alt text-success me-1"></i> Susukan Girang Administration System</p>
    </div>
    <button class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm border-0" style="background: var(--primary-emerald);" data-bs-toggle="modal" data-bs-target="#modalTambahPenduduk">
        <i class="fas fa-plus-circle me-2"></i>Registrasi Warga
    </button>
</div>

<?php if(isset($_SESSION['msg'])): ?>
    <div class="alert alert-<?= $_SESSION['msg_type'] ?> border-0 shadow-sm mb-4 d-flex align-items-center" style="border-radius: 15px;">
        <i class="fas fa-check-circle me-3 fs-4"></i>
        <div><?= $_SESSION['msg'] ?></div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
<?php endif; ?>

<div class="card card-custom search-card mb-4 p-4 shadow-sm border-0">
    <form action="dashboard.php" method="GET" class="row g-3 align-items-center">
        <input type="hidden" name="page" value="penduduk">
        <div class="col-md-9">
            <div class="input-group input-group-lg">
                <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-4"><i class="fas fa-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0 rounded-end-pill fs-6" placeholder="Masukkan NIK atau Nama Lengkap warga..." value="<?= htmlspecialchars($search ?? ''); ?>">
            </div>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-dark w-100 rounded-pill py-3 fw-bold">Tampilkan Data</button>
        </div>
    </form>
</div>

<div class="card card-custom shadow-sm overflow-hidden border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Urutan</th>
                    <th>Identitas (NIK)</th>
                    <th>Nama Lengkap</th>
                    <th>Wilayah (RT/RW)</th>
                    <th>Peran Keluarga</th>
                    <th class="text-center">Manajemen</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($pendudukData)): ?>
                    <tr><td colspan="6" class="text-center py-5">
                        <img src="https://cdn-icons-png.flaticon.com/512/7465/7465679.png" width="80" class="opacity-25 mb-3">
                        <p class="text-muted fw-bold">Warga tidak ditemukan atau data masih kosong.</p>
                    </td></tr>
                <?php else: ?>
                    <?php $no = 1; foreach($pendudukData as $row) : ?>
                    <tr>
                        <td class="ps-4 text-muted small"><?= $no++; ?></td>
                        <td><span class="nik-code"><?= $row['nik']; ?></span></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-2 text-success" style="width: 32px; height: 32px;">
                                    <i class="fas fa-user small"></i>
                                </div>
                                <span class="fw-bold text-dark"><?= htmlspecialchars($row['nama']); ?></span>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-white text-dark border rounded-pill px-3">
                                RT <?= $row['rt']; ?> / RW <?= $row['rw']; ?>
                            </span>
                        </td>
                        <td>
                            <?php $isKK = ($row['status_keluarga'] == 'Kepala Keluarga'); ?>
                            <span class="badge rounded-pill px-3 py-2 <?= $isKK ? 'status-badge-kk' : 'status-badge-member' ?>">
                                <i class="fas <?= $isKK ? 'fa-home' : 'fa-users' ?> me-1"></i>
                                <?= $row['status_keluarga']; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-action btn-outline-warning rounded-circle shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEditPenduduk<?= $row['id']; ?>">
                                <i class="fas fa-pen small"></i>
                            </button>
                            <a href="dashboard.php?page=penduduk&action=delete_penduduk&id=<?= $row['id']; ?>" class="btn btn-action btn-outline-danger rounded-circle shadow-sm" onclick="return confirm('Hapus data warga ini?')">
                                <i class="fas fa-trash-alt small"></i>
                            </a>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEditPenduduk<?= $row['id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg">
                                <div class="modal-header bg-warning py-3 px-4">
                                    <h5 class="modal-title fw-bold text-dark"><i class="fas fa-edit me-2"></i>Perbarui Profil Warga</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="dashboard.php?page=penduduk" method="POST">
                                    <div class="modal-body p-4">
                                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                        <div class="mb-3">
                                            <label class="small fw-bold text-uppercase text-muted mb-2">Nomor Induk Kependudukan</label>
                                            <input type="text" name="nik" class="form-control form-control-lg fs-6 rounded-3" value="<?= $row['nik'] ?>" maxlength="16" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small fw-bold text-uppercase text-muted mb-2">Nama Lengkap Sesuai KTP</label>
                                            <input type="text" name="nama" class="form-control form-control-lg fs-6 rounded-3" value="<?= htmlspecialchars($row['nama']) ?>" required>
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-6">
                                                <label class="small fw-bold text-uppercase text-muted mb-2">RT</label>
                                                <input type="number" name="rt" class="form-control rounded-3" value="<?= $row['rt'] ?>" required>
                                            </div>
                                            <div class="col-6">
                                                <label class="small fw-bold text-uppercase text-muted mb-2">RW</label>
                                                <input type="number" name="rw" class="form-control rounded-3" value="<?= $row['rw'] ?>" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small fw-bold text-uppercase text-muted mb-2">Status Dalam Keluarga</label>
                                            <select name="status_keluarga" class="form-select form-select-lg fs-6 rounded-3">
                                                <option value="Kepala Keluarga" <?= ($row['status_keluarga'] == 'Kepala Keluarga' ? 'selected' : '') ?>>Kepala Keluarga</option>
                                                <option value="Anggota Keluarga" <?= ($row['status_keluarga'] == 'Anggota Keluarga' ? 'selected' : '') ?>>Anggota Keluarga</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 p-4 pt-0">
                                        <button type="submit" name="ubah_warga" class="btn btn-warning w-100 rounded-pill py-3 fw-bold shadow">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambahPenduduk" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white py-3 px-4" style="background: var(--primary-emerald);">
                <h5 class="modal-title fw-bold"><i class="fas fa-user-plus me-2"></i>Registrasi Warga Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="dashboard.php?page=penduduk" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="small fw-bold text-uppercase text-muted mb-2">NIK (Wajib 16 Digit)</label>
                        <input type="text" name="nik" class="form-control form-control-lg fs-6 rounded-3 border-2" placeholder="Contoh: 3207xxxxxxxxxxxx" maxlength="16" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-uppercase text-muted mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control form-control-lg fs-6 rounded-3 border-2" placeholder="Masukkan nama lengkap..." required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="small fw-bold text-uppercase text-muted mb-2">RT</label>
                            <input type="number" name="rt" class="form-control rounded-3 border-2" placeholder="001" required>
                        </div>
                        <div class="col-6">
                            <label class="small fw-bold text-uppercase text-muted mb-2">RW</label>
                            <input type="number" name="rw" class="form-control rounded-3 border-2" placeholder="005" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-uppercase text-muted mb-2">Status Keluarga</label>
                        <select name="status_keluarga" class="form-select form-select-lg fs-6 rounded-3 border-2">
                            <option value="Kepala Keluarga">Kepala Keluarga</option>
                            <option value="Anggota Keluarga">Anggota Keluarga</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" name="tambah_warga" class="btn btn-success w-100 rounded-pill py-3 fw-bold shadow" style="background: var(--secondary-emerald);">Daftarkan Warga</button>
                </div>
            </form>
        </div>
    </div>
</div>