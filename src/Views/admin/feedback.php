<style>
    .feedback-card {
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.05) !important;
    }
    .feedback-card:hover {
        background-color: #f8fafc;
        transform: scale(1.002);
    }
    .avatar-circle {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-weight: bold;
        font-size: 1.2rem;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }
    .badge-kegiatan {
        background: rgba(14, 165, 233, 0.12);
        color: #0284c7;
        border: 1px solid rgba(14, 165, 233, 0.2);
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.3px;
        white-space: normal;
        text-align: left;
    }
    .search-box-modern {
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 25px rgba(0,0,0,0.04);
        background: white;
    }
    .table thead th {
        background-color: #f8fafc;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        border: none;
        padding: 15px 20px;
    }
    .comment-bubble {
        background-color: #f1f5f9;
        border-left: 4px solid #6366f1;
        border-radius: 8px;
        padding: 12px 16px;
        position: relative;
    }
    .btn-delete-modern {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: #94a3b8;
        transition: all 0.2s;
        border: 1px solid #f1f5f9;
        background: white;
    }
    .btn-delete-modern:hover {
        background-color: #fee2e2;
        color: #ef4444;
        border-color: #fecaca;
        transform: rotate(8deg);
    }
</style>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold text-dark mb-1">Aspirasi Warga</h2>
        <p class="text-muted mb-0">Kelola feedback dan komentar masyarakat secara real-time.</p>
    </div>
    <div class="text-md-end">
        <div class="p-2 px-3 bg-white rounded-pill shadow-sm border d-inline-flex align-items-center">
            <div class="bg-primary rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                <i class="fas fa-comments text-white small"></i>
            </div>
            <span class="text-dark small fw-bold">Total: <?= count($feedbackData); ?> Masukan</span>
        </div>
    </div>
</div>

<?php if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-<?= $_SESSION['msg_type']; ?> border-0 shadow-sm d-flex align-items-center mb-4" role="alert" style="border-radius: 12px;">
        <div class="bg-<?= $_SESSION['msg_type']; ?> text-white rounded-circle p-2 me-3 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
            <i class="fas <?= $_SESSION['msg_type'] == 'success' ? 'fa-check' : 'fa-exclamation'; ?> small"></i>
        </div>
        <div class="fw-bold small"><?= $_SESSION['msg']; ?></div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['msg']); unset($_SESSION['msg_type']); ?>
<?php endif; ?>

<div class="row mb-4">
    <div class="col-md-8 col-lg-5">
        <form action="" method="GET" class="search-box-modern d-flex align-items-center p-1">
            <input type="hidden" name="page" value="feedback">
            <div class="input-group">
                <span class="input-group-text bg-transparent border-0 ps-3 text-muted">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" name="search" class="form-control border-0 py-2" 
                       placeholder="Cari nama warga atau judul kegiatan..." 
                       value="<?= htmlspecialchars($_GET['search'] ?? ''); ?>" 
                       style="box-shadow: none; font-size: 0.95rem;">
                
                <button type="submit" class="btn btn-primary px-4 py-2 d-flex align-items-center gap-2 shadow-sm" style="border-radius: 12px;">
                    <span class="fw-bold small">Cari Data</span>
                </button>
            </div>
        </form>
    </div>
    
    <?php if(isset($_GET['search']) && $_GET['search'] != ''): ?>
    <div class="col-md-3 d-flex align-items-center">
        <a href="?page=feedback" class="btn btn-link text-danger text-decoration-none small fw-bold p-0">
            <i class="fas fa-times-circle me-1"></i> Reset Pencarian
        </a>
    </div>
    <?php endif; ?>
</div>

<div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 24px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Pengirim</th>
                    <th>Detail Masukan</th>
                    <th>Kategori Kegiatan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($feedbackData)) : foreach($feedbackData as $row) : ?>
                <tr class="feedback-card">
                    <td class="ps-4 py-4">
                        <div class="d-flex align-items-center">
                            <div class="avatar-circle me-3">
                                <?= strtoupper(substr($row['nama_warga'], 0, 1)); ?>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.95rem;"><?= htmlspecialchars($row['nama_warga']); ?></h6>
                                <small class="text-muted" style="font-size: 0.75rem;">
                                    <i class="far fa-calendar-alt me-1 text-primary"></i><?= date('d M Y', strtotime($row['tanggal_kirim'])); ?>
                                </small>
                            </div>
                        </div>
                    </td>
                    
                    <td style="min-width: 250px;">
                        <div class="comment-bubble shadow-sm">
                            <p class="mb-0 text-dark small" style="line-height: 1.6; font-style: italic;">
                                "<?= nl2br(htmlspecialchars($row['isi_feedback'])); ?>"
                            </p>
                        </div>
                        <div class="mt-2 ps-1">
                            <small class="text-muted" style="font-size: 0.7rem;">
                                <i class="far fa-clock me-1"></i>Terikirim pukul <?= date('H:i', strtotime($row['tanggal_kirim'])); ?> WIB
                            </small>
                        </div>
                    </td>
                    
                    <td>
                        <div class="badge badge-kegiatan rounded-pill px-3 py-2 border shadow-xs">
                            <i class="fas fa-tag me-1 small opacity-75"></i> 
                            <?= htmlspecialchars($row['judul']); ?>
                        </div>
                    </td>
                    
                    <td class="text-center">
                        <div class="d-flex justify-content-center">
                            <a href="?page=feedback&action=delete_feedback&id=<?= $row['id_feedback']; ?>" 
                               class="btn-delete-modern shadow-sm" 
                               title="Hapus Aspirasi"
                               onclick="return confirm('Hapus aspirasi dari <?= $row['nama_warga']; ?>?')">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <div class="py-4">
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                                <i class="fas fa-comment-slash fa-3x text-muted opacity-25"></i>
                            </div>
                            <h5 class="fw-bold text-dark">Belum Ada Masukan</h5>
                            <p class="text-muted small mx-auto" style="max-width: 300px;">Aspirasi atau feedback dari masyarakat akan muncul secara otomatis di sini.</p>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>