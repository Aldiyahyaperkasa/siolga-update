<?= $this->extend('admin/layout') ?>
<?= $this->section('konten') ?>

<div class="page-heading mb-4">
    <h3 class="fw-bold text-dark d-flex align-items-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="#f4a261" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2">
            <path d="M12 2L2 7l10 5 10-5-10-5z"/>
            <polyline points="2 17 12 22 22 17"/>
            <polyline points="2 12 12 17 22 12"/>
        </svg>
        Edit Prestasi
    </h3>
    <p class="text-muted">Perbarui data prestasi olahraga</p>
</div>

<div class="page-content">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="<?= site_url('admin/prestasi/update/'.$prestasi['id_prestasi']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Deskripsi Kegiatan</label>
                        <textarea name="deskripsi" class="form-control" rows="4" required><?= esc($prestasi['deskripsi']) ?></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Lokasi Kegiatan</label>
                        <input type="text" name="lokasi" class="form-control" value="<?= esc($prestasi['lokasi']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Level Prestasi</label>
                        <select name="level" class="form-select" required>
                            <option value="">-- Pilih Level --</option>
                            <?php foreach ($levelList as $level): ?>
                                <option value="<?= $level ?>" <?= $prestasi['level'] === $level ? 'selected' : '' ?>>
                                    <?= $level ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Cabang Olahraga</label>
                        <select name="id_cabor" class="form-select" required>
                            <option value="">-- Pilih Cabang Olahraga --</option>
                            <?php foreach ($cabor as $cb): ?>
                                <option value="<?= $cb['id_cabor']; ?>" <?= $cb['id_cabor'] == $prestasi['id_cabor'] ? 'selected' : '' ?>>
                                    <?= $cb['kode_cabor']; ?> - <?= $cb['nama_cabor']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ganti Foto (Opsional)</label>
                        <input type="file" name="foto" id="foto" class="form-control" accept="image/*" onchange="previewImage(event)">
                        <small class="text-muted">Format: JPG/PNG, maksimal 2MB</small>

                        <!-- Preview Foto Lama -->
                        <div class="mt-3">
                            <?php if ($prestasi['foto']): ?>
                                <p class="text-muted mb-1">Foto saat ini:</p>
                                <img src="<?= base_url('uploads/prestasi/'.$prestasi['foto']) ?>" alt="foto" style="max-width: 180px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                            <?php else: ?>
                                <p class="text-muted">Tidak ada foto.</p>
                            <?php endif; ?>
                        </div>

                        <!-- Preview Foto Baru -->
                        <div class="mt-2">
                            <img id="preview" src="#" alt="" style="max-width: 180px; display: none; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-between">
                    <a href="<?= site_url('admin/prestasi') ?>" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn rounded-pill px-4 text-white" style="background-color: #e76f51;">
                        <i class="bi bi-save"></i> Update Prestasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?= $this->endSection() ?>
