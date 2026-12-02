```php
<?= $this->extend('admin/layout') ?>
<?= $this->section('konten') ?>

<div class="page-heading mb-4">
    <h3 class="fw-bold text-dark d-flex align-items-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="#007bff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2">
            <path d="M3 7l9-4 9 4-9 4-9-4z"/>
            <path d="M3 17l9 4 9-4"/>
            <path d="M3 12l9 4 9-4"/>
        </svg>
        Tambah Sarana & Prasarana
    </h3>
    <p class="text-muted">Isi informasi fasilitas dengan lengkap dan benar</p>
</div>

<div class="page-content">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="<?= site_url('admin/sarana-prasarana/store') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row g-3">
                    <!-- Nama Fasilitas -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Fasilitas</label>
                        <input type="text" name="nama_fasilitas" class="form-control" placeholder="Contoh: Gedung Serbaguna" required>
                    </div>

                    <!-- Tipe Fasilitas -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tipe Fasilitas</label>
                        <input type="text" name="tipe_fasilitas" class="form-control" placeholder="Contoh: Gedung / Lapangan" required>
                    </div>

                    <!-- Lokasi (opsional) -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Lokasi (Opsional)</label>
                        <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Kompleks Stadion Kudungga, Sangatta">
                    </div>

                    <!-- Kepemilikan -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kepemilikan</label>
                        <input type="text" name="kepemilikan" class="form-control" placeholder="Contoh: Dispora Kutai Timur" required>
                    </div>

                    <!-- Upload Gambar -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Upload Gambar (Opsional)</label>
                        <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*" onchange="previewImage(event)">
                        <small class="text-muted">Format: JPG/PNG, maksimal 2MB</small>

                        <!-- Preview Gambar -->
                        <div class="mt-2">
                            <img id="preview" src="#" alt="Preview Gambar" style="max-width: 180px; display:none; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-between">
                    <a href="<?= site_url('admin/sarana-prasarana') ?>" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn rounded-pill px-4 text-white" style="background-color:#007bff;">
                        <i class="bi bi-save me-1"></i> Simpan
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
