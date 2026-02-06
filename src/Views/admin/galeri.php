<style>
    :root {
        --grad-primary: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        --grad-danger: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
    }

    .upload-card {
        border: 2px dashed #e2e8f0 !important;
        transition: all 0.3s ease;
        background: #f8fafc;
    }

    .upload-card:hover {
        border-color: #6366f1 !important;
        background: #f1f5f9;
    }

    .gallery-item {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
    }

    .gallery-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }

    .img-container {
        position: relative;
        height: 180px;
        overflow: hidden;
    }

    .img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .gallery-item:hover .img-container img {
        transform: scale(1.1);
    }

    .btn-grad-primary {
        background: var(--grad-primary);
        color: white;
        border: none;
        box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);
    }

    .btn-grad-primary:hover {
        color: white;
        opacity: 0.9;
    }

    #preview-container img {
        max-height: 100px;
        border-radius: 10px;
        margin-top: 10px;
        display: none;
    }

    .badge-date {
        position: absolute;
        top: 10px;
        left: 10px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(4px);
        color: #1e293b;
        font-size: 0.7rem;
        font-weight: bold;
        padding: 5px 10px;
        border-radius: 8px;
        z-index: 2;
    }
</style>

<div class="container-fluid pb-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold text-dark mb-1">Galeri Visual Dusun</h2>
            <p class="text-muted mb-0">Dokumentasi momen dan kegiatan warga dalam satu tempat.</p>
        </div>
        <div class="p-2 px-3 bg-white rounded-pill shadow-sm border d-inline-flex align-items-center">
            <i class="fas fa-images text-primary me-2"></i>
            <span class="text-dark small fw-bold">Total: <?= count($galeriData); ?> Foto</span>
        </div>
    </div>

    <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-<?= $_SESSION['msg_type']; ?> border-0 shadow-sm d-flex align-items-center mb-4" role="alert" style="border-radius: 12px;">
            <i class="fas fa-info-circle me-3"></i>
            <div><?= $_SESSION['msg']; ?></div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['msg']); unset($_SESSION['msg_type']); ?>
    <?php endif; ?>

    <div class="card shadow-sm border-0 mb-5" style="border-radius: 20px;">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4 text-dark"><i class="fas fa-cloud-upload-alt me-2 text-primary"></i>Unggah Dokumentasi Baru</h5>
            <form action="" method="POST" enctype="multipart/form-data" class="row g-4">
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-uppercase text-muted">Judul Kegiatan / Foto</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-pen text-muted"></i></span>
                        <input type="text" name="judul" class="form-control border-0 bg-light" placeholder="Contoh: Kerja Bakti RT 01..." required>
                    </div>
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-bold text-uppercase text-muted">Pilih Berkas Gambar</label>
                    <input type="file" name="foto" id="fotoInput" class="form-control border-0 bg-light" accept="image/*" required>
                    <div id="preview-container">
                        <img id="imgPreview" src="" alt="Preview">
                    </div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" name="tambah_galeri" class="btn btn-grad-primary w-100 py-2 fw-bold">
                        Upload
                    </button>
                </div>
            </form>
        </div>
    </div>

    <h5 class="fw-bold mb-4 text-dark">Koleksi Foto Terkini</h5>
    <div class="row g-4">
        <?php if (!empty($galeriData)): ?>
            <?php foreach ($galeriData as $row): ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card gallery-item border-0 shadow-sm h-100 bg-white">
                        <div class="img-container">
                            <span class="badge-date">
                                <i class="far fa-image me-1"></i> Gallery
                            </span>
                            <img src="assets/images/kegiatan/<?= $row['nama_foto']; ?>" 
                                 onerror="this.src='https://placehold.co/600x400?text=No+Image';">
                        </div>
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <h6 class="fw-bold text-dark mb-3 text-truncate"><?= htmlspecialchars($row['judul']); ?></h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">ID: #<?= $row['id']; ?></small>
                                <a href="?page=galeri&action=delete_galeri&id=<?= $row['id']; ?>" 
                                   class="btn btn-sm btn-light text-danger rounded-circle p-2"
                                   style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;"
                                   onclick="return confirm('Hapus foto ini dari galeri?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <img src="https://cdn-icons-png.flaticon.com/512/1375/1375106.png" width="100" class="opacity-25 mb-3">
                    <p class="text-muted">Galeri masih kosong, mulai unggah momen pertama!</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.getElementById('fotoInput').onchange = evt => {
        const [file] = document.getElementById('fotoInput').files
        if (file) {
            const preview = document.getElementById('imgPreview');
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    }
</script>