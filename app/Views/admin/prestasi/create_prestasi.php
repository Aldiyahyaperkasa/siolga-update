<?= $this->extend('admin/layout') ?>
<?= $this->section('konten') ?>

<div class="page-heading mb-4">
    <h3 class="fw-bold text-dark d-flex align-items-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="#2a9d8f" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-2">
            <path d="M12 2L2 7l10 5 10-5-10-5z"/>
            <polyline points="2 17 12 22 22 17"/>
            <polyline points="2 12 12 17 22 12"/>
        </svg>
        Tambah Prestasi
    </h3>
    <p class="text-muted">Isi informasi prestasi dengan lengkap dan benar</p>
</div>

<div class="page-content">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="<?= site_url('admin/prestasi/store') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Deskripsi Kegiatan</label>
                        <textarea name="deskripsi" class="form-control" rows="4" placeholder="Tuliskan deskripsi kegiatan prestasi..." required></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Lokasi Kegiatan</label>
                        <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Gelora Kutim, Sangatta" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Level Prestasi</label>
                        <select name="level" class="form-select" required>
                            <option value="">-- Pilih Level --</option>
                            <?php foreach ($levelList as $level): ?>
                                <option value="<?= $level ?>"><?= $level ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Cabang Olahraga</label>
                        <div class="search-box select-box">
                            <select name="id_cabor" id="caborSelect" required>
                                <option value="">Pilih Cabang Olahraga</option>
                                <?php foreach ($cabor as $cb): ?>
                                    <option value="<?= $cb['id_cabor']; ?>">
                                        <?= esc($cb['kode_cabor']); ?> - <?= esc($cb['nama_cabor']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <small class="text-muted">Ketik untuk mencari cabang olahraga</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Upload Foto (Opsional)</label>
                        <input type="file" name="foto" id="foto" class="form-control" accept="image/*" onchange="previewImage(event)">
                        <small class="text-muted">Format: JPG/PNG, maksimal 2MB</small>

                        <!-- Preview Foto -->
                        <div class="mt-2">
                            <img id="preview" src="#" alt="" style="max-width: 180px; display: none; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-between">
                    <a href="<?= site_url('admin/prestasi') ?>" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn rounded-pill px-4 text-white" style="background-color: #2a9d8f;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l7 7v9a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                        </svg>
                        Simpan Prestasi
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    new TomSelect('#caborSelect', {
        placeholder: 'Cari Cabang Olahraga...',
        allowEmptyOption: true,
        create: false,
        searchField: ['text'],
        maxOptions: 100,
        render: {
            no_results: function () {
                return '<div class="px-3 py-2 text-muted">Tidak ditemukan</div>';
            }
        }
    });
});
</script>

<?= $this->endSection() ?>
