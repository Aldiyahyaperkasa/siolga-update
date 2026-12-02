<?= $this->extend('admin/layout') ?>
<?= $this->section('konten') ?>

<div class="page-heading mb-4">
    <h3 class="fw-bold text-dark d-flex align-items-center">
        <i class="bi bi-pencil-square text-primary me-2"></i> Edit Sarana & Prasarana
    </h3>
    <p class="text-muted">Perbarui data fasilitas olahraga dengan benar</p>
</div>

<div class="page-content">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="<?= site_url('admin/sarana-prasarana/update/'.$sarana['id_sarana']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row g-3">
                    <!-- Nama Fasilitas -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Fasilitas</label>
                        <input type="text" name="nama_fasilitas" class="form-control" 
                               value="<?= esc($sarana['nama_fasilitas']); ?>" required>
                    </div>

                    <!-- Tipe Fasilitas -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tipe Fasilitas</label>
                        <input type="text" name="tipe_fasilitas" class="form-control" 
                               value="<?= esc($sarana['tipe_fasilitas']); ?>" required>
                    </div>

                    <!-- Lokasi -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" 
                               value="<?= esc($sarana['lokasi']); ?>">
                    </div>

                    <!-- Kepemilikan -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kepemilikan</label>
                        <input type="text" name="kepemilikan" class="form-control" 
                               value="<?= esc($sarana['kepemilikan']); ?>" required>
                    </div>

                    <!-- Upload Gambar -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ganti Gambar (Opsional)</label>
                        <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*" onchange="previewImage(event)">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>

                        <!-- Preview -->
                        <div class="mt-3">
                            <?php if (!empty($sarana['gambar'])): ?>
                                <img id="preview" 
                                     src="<?= base_url('uploads/sarana/'.$sarana['gambar']); ?>" 
                                     alt="Gambar Lama" 
                                     style="max-width:180px;border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,0.1);">
                            <?php else: ?>
                                <img id="preview" src="#" alt="Preview Gambar" style="max-width:180px;display:none;border-radius:10px;">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-between">
                    <a href="<?= site_url('admin/sarana-prasarana') ?>" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-save me-1"></i> Perbarui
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
