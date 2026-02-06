<style>
    :root {
        --primary-indigo: #6366f1;
        --accent-cyan: #06b6d4;
        --soft-indigo: rgba(99, 102, 241, 0.1);
        --grad-primary: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        --grad-success: linear-gradient(135deg, #0ea5e9 0%, #22c55e 100%);
    }

    .btn-gradient-primary {
        background: var(--grad-primary);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }

    .btn-gradient-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(168, 85, 247, 0.4);
        color: white;
    }

    .btn-gradient-success {
        background: var(--grad-success);
        border: none;
        color: white;
        transition: all 0.3s ease;
    }

    .btn-gradient-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(34, 197, 94, 0.4);
        color: white;
    }

    .btn-close-modern {
        background-color: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        padding: 0.7rem;
        opacity: 0.8;
        transition: all 0.3s ease;
        background-size: 0.8rem;
    }

    .btn-close-modern:hover {
        background-color: rgba(255, 255, 255, 0.4);
        opacity: 1;
        transform: rotate(90deg);
    }

    .card-custom {
        border-radius: 20px;
        transition: transform 0.3s ease;
    }

    .table thead th {
        background-color: #f8fafc;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1.5px;
        font-weight: 700;
        color: #64748b;
        border: none;
        padding: 1.25rem 1rem;
    }

    .perangkat-row {
        transition: all 0.2s;
    }

    .perangkat-row:hover {
        background-color: var(--soft-indigo) !important;
    }

    .badge-jabatan {
        background: linear-gradient(135deg, var(--primary-indigo) 0%, var(--accent-cyan) 100%);
        color: white;
        font-weight: 500;
        padding: 8px 16px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(99, 102, 241, 0.2);
    }

    .avatar-placeholder {
        width: 40px;
        height: 40px;
        background: #e2e8f0;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-weight: bold;
        font-size: 0.9rem;
    }

    .btn-action-edit {
        background: #fffbeb;
        color: #d97706;
        border: 1px solid #fde68a;
    }

    .btn-action-edit:hover {
        background: #fde68a;
        color: #92400e;
    }

    .btn-action-delete {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    .btn-action-delete:hover {
        background: #fecaca;
        color: #991b1b;
    }

    .modal-indigo .modal-header {
        background: linear-gradient(135deg, var(--primary-indigo) 0%, #4f46e5 100%);
        border-radius: 20px 20px 0 0;
    }

    .form-control-modern {
        border: 2px solid #f1f5f9;
        border-radius: 12px;
        padding: 12px 15px;
        transition: all 0.3s;
    }

    .form-control-modern:focus {
        border-color: var(--primary-indigo);
        box-shadow: 0 0 0 4px var(--soft-indigo);
        background: white;
    }
</style>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold text-dark mb-1">Struktur Perangkat Dusun</h2>
        <p class="text-muted mb-0"><i class="fas fa-sitemap me-2 text-indigo"></i>Kelola hierarki dan pejabat resmi lingkungan.</p>
    </div>
    <button class="btn btn-indigo text-white rounded-pill px-4 py-2 shadow-lg fw-bold" style="background-color: var(--primary-indigo);" data-bs-toggle="modal" data-bs-target="#modalTambahPerangkat">
        <i class="fas fa-plus-circle me-2"></i>Tambah Perangakat
    </button>
</div>

<?php if(isset($_SESSION['msg'])): ?>
    <div class="alert alert-<?= $_SESSION['msg_type']; ?> border-0 shadow-sm d-flex align-items-center p-3 mb-4" role="alert" style="border-radius: 15px; background-color: #f0fdf4; color: #166534;">
        <i class="fas fa-check-circle me-3 fs-4"></i>
        <div class="fw-bold"><?= $_SESSION['msg']; ?></div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
<?php endif; ?>

<div class="card card-custom shadow-sm overflow-hidden border-0 bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">No</th>
                    <th>Informasi Jabatan</th>
                    <th>Nama Pejabat</th>
                    <th class="text-center">Kendali</th>
                </tr>
            </thead>
            <tbody>
                <?php $no_p = 1; foreach($perangkatData as $p) : 
                    $initials = strtoupper(substr($p['nama'], 0, 1));
                ?>
                <tr class="perangkat-row">
                    <td class="ps-4 text-muted fw-bold"><?php echo str_pad($no_p++, 2, '0', STR_PAD_LEFT); ?></td>
                    <td>
                        <span class="badge-jabatan">
                            <?php echo $p['jabatan']; ?>
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar-placeholder me-3">
                                <?php echo $initials; ?>
                            </div>
                            <span class="fw-bold text-dark fs-6"><?php echo htmlspecialchars($p['nama']); ?></span>
                        </div>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            <button class="btn btn-sm btn-action-edit rounded-pill px-3 py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEditPerangkat<?php echo $p['id']; ?>">
                                <i class="fas fa-pen-nib me-1"></i> Edit
                            </button>
                            <a href="dashboard.php?page=perangkat&action=delete_perangkat&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-action-delete rounded-pill px-3 py-2 fw-bold shadow-sm" onclick="return confirm('Hapus perangkat ini?')">
                                <i class="fas fa-trash-alt me-1"></i> Hapus
                            </a>
                        </div>
                    </td>
                </tr>

                <div class="modal fade" id="modalEditPerangkat<?php echo $p['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg modal-indigo" style="border-radius: 25px;">
                            <div class="modal-header text-white p-4">
                                <h5 class="modal-title fw-bold"><i class="fas fa-user-edit me-2"></i>Perbarui Data</h5>
                                <button type="button" class="btn-close btn-close-white btn-close-modern" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="dashboard.php?page=perangkat" method="POST">
                                <div class="modal-body p-4">
                                    <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                                    <div class="mb-4">
                                        <label class="form-label small fw-bold text-uppercase text-muted">Jabatan Resmi</label>
                                        <input type="text" name="jabatan" class="form-control form-control-modern" value="<?php echo $p['jabatan']; ?>" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small fw-bold text-uppercase text-muted">Nama Lengkap & Gelar</label>
                                        <input type="text" name="nama" class="form-control form-control-modern" value="<?php echo $p['nama']; ?>" required>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 p-4 pt-0">
                                    <button type="submit" name="ubah_perangkat" class="btn btn-gradient-success w-100 rounded-pill py-3 fw-bold shadow">
                                        <i class="fas fa-sync-alt me-2"></i>Simpan Data
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if(empty($perangkatData)): ?>
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <div class="opacity-25 mb-3"><i class="fas fa-folder-open fa-4x text-indigo"></i></div>
                            <h6 class="text-muted fw-bold">Belum ada perangkat dusun yang terdaftar.</h6>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambahPerangkat" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg modal-indigo" style="border-radius: 25px;">
            <div class="modal-header text-white p-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i>Tambah Perangkat</h5>
                <button type="button" class="btn-close btn-close-white btn-close-modern" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="dashboard.php?page=perangkat" method="POST">
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-uppercase text-muted">Fungsi / Jabatan</label>
                        <input type="text" name="jabatan" class="form-control form-control-modern shadow-sm" placeholder="Contoh: Sekretaris Dusun" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-uppercase text-muted">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control form-control-modern shadow-sm" placeholder="Masukkan nama lengkap" required>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" name="tambah_perangkat" class="btn btn-gradient-primary w-100 rounded-pill py-3 fw-bold shadow">
                        <i class="fas fa-save me-2"></i>Simpan ke Database
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>