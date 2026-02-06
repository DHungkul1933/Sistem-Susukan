<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
        --danger-gradient: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
    }

    .card-custom {
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }

    .table thead th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        font-weight: 700;
        color: #495057;
        border: none;
    }

    .table tbody tr {
        transition: all 0.3s ease;
    }

    .table tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.03);
        transform: scale(1.005);
    }

    .activity-img {
        width: 70px;
        height: 50px;
        object-fit: cover;
        border-radius: 12px;
        transition: transform 0.3s;
    }

    .activity-img:hover {
        transform: scale(1.2);
    }

    .btn-add {
        background: var(--primary-gradient);
        border: none;
        transition: all 0.3s;
    }

    .btn-add:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(13, 110, 253, 0.4);
    }

    .btn-delete-modern {
        background: white;
        color: #dc3545;
        border: 1px solid #fee2e2;
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        transition: all 0.2s;
    }

    .btn-delete-modern:hover {
        background: var(--danger-gradient);
        color: white;
        border: none;
        transform: rotate(8deg);
    }

    .badge-date {
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        padding: 5px 12px;
        border-radius: 8px;
        font-weight: 600;
    }

    /* Modal Styling */
    .modal-content {
        border-radius: 25px;
    }
    .modal-header-gradient {
        background: var(--primary-gradient);
        border-radius: 25px 25px 0 0;
    }
    
    .form-control-modern {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1.5px solid #eee;
    }
    .form-control-modern:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
    }
</style>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold text-dark mb-1">Agenda & Kegiatan</h2>
        <p class="text-muted mb-0"><i class="fas fa-info-circle me-1 text-primary"></i> Kelola publikasi dan jadwal kegiatan masyarakat.</p>
    </div>
    <button class="btn btn-add text-white rounded-pill px-4 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahKegiatan">
        <i class="fas fa-plus-circle me-2"></i>Tambah Agenda Baru
    </button>
</div>

<?php if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-<?= $_SESSION['msg_type']; ?> border-0 shadow-sm d-flex align-items-center mb-4" role="alert" style="border-radius: 15px;">
        <div class="bg-<?= $_SESSION['msg_type']; ?> text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
            <i class="fas fa-check small"></i>
        </div>
        <div class="fw-bold small"><?= $_SESSION['msg']; ?></div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
<?php endif; ?>

<div class="card card-custom border-0 shadow-sm overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">No</th>
                    <th>Visual</th>
                    <th>Detail Kegiatan</th>
                    <th>Jadwal & Tempat</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($kegiatanData as $row) : ?>
                <tr>
                    <td class="ps-4 text-muted fw-bold"><?php echo $no++; ?></td>
                    <td>
                        <?php if ($row['gambar']): ?>
                            <img src="assets/images/kegiatan/<?php echo $row['gambar']; ?>" class="activity-img shadow-sm border" onerror="this.src='https://ui-avatars.com/api/?name=K&background=0D6EFD&color=fff';">
                        <?php else: ?>
                            <div class="activity-img bg-light d-flex align-items-center justify-content-center text-muted small border">No Image</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <h6 class="mb-0 fw-bold text-dark"><?php echo htmlspecialchars($row['judul']); ?></h6>
                        <small class="text-muted text-truncate d-inline-block" style="max-width: 250px;"><?= substr(strip_tags($row['isi']), 0, 50) ?>...</small>
                    </td>
                    <td>
                        <div class="mb-1">
                            <span class="badge-date small"><i class="far fa-calendar-alt me-1"></i><?php echo date('d M Y', strtotime($row['tanggal'])); ?></span>
                        </div>
                        <small class="text-muted"><i class="fas fa-map-marker-alt me-1 text-danger"></i><?php echo htmlspecialchars($row['lokasi']); ?></small>
                    </td>
                    <td class="text-center">
                        <a href="dashboard.php?page=kegiatan&action=delete_kegiatan&id_hapus=<?php echo $row['id']; ?>" 
                           class="btn-delete-modern shadow-sm" 
                           onclick="return confirm('Hapus kegiatan ini?')">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if (empty($kegiatanData)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <img src="https://cdn-icons-png.flaticon.com/512/7465/7465679.png" width="80" class="opacity-25 mb-3">
                            <h6 class="text-muted fw-bold">Belum ada agenda terdaftar.</h6>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambahKegiatan" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header modal-header-gradient text-white p-4">
                <h5 class="modal-title fw-bold"><i class="fas fa-paper-plane me-2"></i>Publish Agenda Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="dashboard.php?page=kegiatan" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Judul Utama</label>
                        <input type="text" name="judul" class="form-control form-control-modern" placeholder="Contoh: Festival Desa 2024" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-uppercase">Tanggal Pelaksanaan</label>
                            <input type="date" name="tanggal" class="form-control form-control-modern" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold text-uppercase">Titik Lokasi</label>
                            <input type="text" name="lokasi" class="form-control form-control-modern" placeholder="Gedung Serbaguna" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase">Detail Deskripsi</label>
                        <textarea name="isi" class="form-control form-control-modern" rows="4" placeholder="Tuliskan detail acara..." required></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-uppercase">Unggah Poster/Foto</label>
                        <div class="p-3 border rounded-3 bg-light text-center">
                            <input type="file" name="gambar" class="form-control mb-1 border-0 bg-transparent" accept="image/*">
                            <small class="text-muted d-block">Rekomendasi ukuran: 1200x800px (Maks 2MB)</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan_kegiatan" class="btn btn-add text-white rounded-pill px-4 fw-bold shadow">
                        <i class="fas fa-check-circle me-2"></i>Simpan Agenda
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>