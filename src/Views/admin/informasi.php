<style>
    :root {
        --accent-color: #6366f1;
        --secondary-accent: #10b981;
    }

    .form-section-title {
        font-size: 0.9rem;
        letter-spacing: 1px;
        color: var(--accent-color);
        border-bottom: 2px solid #f1f5f9;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }

    .info-card {
        border-radius: 20px;
        overflow: hidden;
        background: #ffffff;
    }

    .preview-image-wrapper {
        position: relative;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .preview-image-wrapper:hover {
        transform: scale(1.02);
    }

    .image-overlay-badge {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: rgba(255, 255, 255, 0.9);
        padding: 5px 12px;
        border-radius: 10px;
        font-size: 0.7rem;
        font-weight: bold;
        color: var(--accent-color);
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .form-control {
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        padding: 10px 15px;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: var(--accent-color);
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    .btn-save {
        background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
        border: none;
        padding: 12px 35px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(99, 102, 241, 0.3);
        color: white;
    }

    .icon-box {
        width: 35px;
        height: 35px;
        background: rgba(99, 102, 241, 0.1);
        color: var(--accent-color);
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
    }
</style>

<div class="mb-4">
    <h2 class="fw-bold text-dark">Konfigurasi Profil Dusun</h2>
    <p class="text-muted small">Perbarui informasi publik, visi, misi, dan koordinat wilayah.</p>
</div>

<?php if(isset($_SESSION['msg'])): ?>
    <div class="alert alert-<?= $_SESSION['msg_type'] ?> border-0 shadow-sm mb-4 d-flex align-items-center" style="border-radius: 15px;">
        <i class="fas fa-check-circle me-2"></i>
        <div><?= $_SESSION['msg'] ?></div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
<?php endif; ?>

<div class="card info-card border-0 shadow-sm">
    <div class="card-body p-lg-5">
        <form action="dashboard.php?page=informasi" method="POST" enctype="multipart/form-data">
            
            <div class="text-center mb-5">
                <h6 class="form-section-title text-uppercase fw-bold"><i class="fas fa-image me-2"></i>Identitas Visual</h6>
                <div class="preview-image-wrapper mb-3">
                    <?php if(!empty($info['foto_kegiatan'])): ?>
                        <img src="assets/images/kegiatan/<?= $info['foto_kegiatan']; ?>" 
                             id="imgPreview"
                             class="rounded-4 shadow" 
                             style="width: 100%; max-width: 500px; height: 250px; object-fit: cover;" 
                             onerror="this.src='https://placehold.co/800x400?text=Header+Dusun'">
                        <div class="image-overlay-badge">Pratinjau Saat Ini</div>
                    <?php endif; ?>
                </div>
                <div class="mx-auto" style="max-width: 400px;">
                    <input type="file" name="foto_kegiatan" id="inputFoto" class="form-control" accept="image/*">
                    <small class="text-muted mt-2 d-block small italic">*Gunakan foto landscape berkualitas tinggi (min. 1280x720px)</small>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12">
                    <h6 class="form-section-title text-uppercase fw-bold"><i class="fas fa-bullseye me-2"></i>Filosofi Dusun</h6>
                </div>
                <div class="col-12 mb-2">
                    <label class="fw-bold mb-2 small text-dark text-uppercase">Tentang Dusun</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Ceritakan sejarah singkat atau profil dusun..."><?= htmlspecialchars($info['deskripsi'] ?? ''); ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-2 small text-dark text-uppercase">Visi Utama</label>
                    <input type="text" name="visi" class="form-control" placeholder="Mewujudkan dusun yang..." value="<?= htmlspecialchars($info['visi'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label class="fw-bold mb-2 small text-dark text-uppercase">Misi Utama</label>
                    <input type="text" name="misi" class="form-control" placeholder="Poin-poin aksi..." value="<?= htmlspecialchars($info['misi'] ?? ''); ?>">
                </div>

                <div class="col-12 mt-5">
                    <h6 class="form-section-title text-uppercase fw-bold"><i class="fas fa-map-marked-alt me-2"></i>Data Geografis</h6>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold mb-2 small text-dark text-uppercase">Batas Utara</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-arrow-up text-muted small"></i></span>
                        <input type="text" name="batas_utara" class="form-control border-start-0 ps-0" value="<?= htmlspecialchars($info['batas_utara'] ?? ''); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold mb-2 small text-dark text-uppercase">Batas Selatan</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-arrow-down text-muted small"></i></span>
                        <input type="text" name="batas_selatan" class="form-control border-start-0 ps-0" value="<?= htmlspecialchars($info['batas_selatan'] ?? ''); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold mb-2 small text-dark text-uppercase">Topografi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-mountain text-muted small"></i></span>
                        <input type="text" name="topografi" class="form-control border-start-0 ps-0" value="<?= htmlspecialchars($info['topografi'] ?? ''); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold mb-2 small text-dark text-uppercase">Luas Wilayah</label>
                    <div class="input-group">
                        <input type="text" name="luas_wilayah" class="form-control border-end-0" value="<?= htmlspecialchars($info['luas_wilayah'] ?? ''); ?>">
                        <span class="input-group-text bg-white fw-bold small text-muted">Ha</span>
                    </div>
                </div>
                
                <div class="col-12">
                    <label class="fw-bold mb-2 small text-dark text-uppercase">Google Maps Embed Link (URL Src Only)</label>
                    <div class="input-group shadow-sm border rounded-3">
                        <span class="input-group-text bg-white border-0"><i class="fas fa-link text-primary"></i></span>
                        <input type="text" name="link_maps" class="form-control border-0" placeholder="https://www.google.com/maps/embed?..." value="<?= htmlspecialchars($info['link_maps'] ?? ''); ?>">
                    </div>
                    <p class="small text-muted mt-2"><i class="fas fa-info-circle me-1"></i>Salin hanya bagian link didalam tanda petik atribut <b>src</b> pada kode embed Google Maps.</p>
                </div>

                <div class="col-12 mt-5 text-center">
                    <button type="submit" name="update_informasi" class="btn btn-save rounded-pill shadow">
                        <i class="fas fa-cloud-upload-alt me-2"></i> Update Informasi Sekarang
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    inputFoto.onchange = evt => {
        const [file] = inputFoto.files
        if (file) {
            imgPreview.src = URL.createObjectURL(file)
        }
    }
</script>