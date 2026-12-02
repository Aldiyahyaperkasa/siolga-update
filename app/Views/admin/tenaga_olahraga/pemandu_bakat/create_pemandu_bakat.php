<?= $this->extend('admin/layout') ?>
<?= $this->section('konten') ?>

<div class="page-heading mb-4">
    <h3 class="fw-bold text-dark">
        <i class="bi bi-search-heart-fill text-primary me-2"></i> Tambah Pemandu Bakat
    </h3>
    <p class="text-muted">Lengkapi data pemandu bakat olahraga dengan lengkap untuk didaftarkan dalam sistem.</p>
</div>

<div class="page-content">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="<?= site_url('admin/tenaga-olahraga/pemandu-bakat/store') ?>" 
                  method="post" enctype="multipart/form-data" 
                  class="needs-validation" novalidate>
                <?= csrf_field() ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" 
                               class="form-control rounded-3 shadow-sm" 
                               placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" 
                               class="form-control rounded-3 shadow-sm" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Jenis Kelamin</label>
                        <select name="gender" class="form-select rounded-3 shadow-sm" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Level</label>
                        <select name="level" class="form-select rounded-3 shadow-sm" required>
                            <option value="">-- Pilih Level --</option>
                            <?php foreach ($levelList as $level): ?>
                                <option value="<?= $level ?>"><?= $level ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Cabang Olahraga</label>
                        <div class="search-box select-box">
                            <select name="id_cabor" id="caborSelect" required>
                                <option value="">-- Pilih Cabang Olahraga --</option>
                                <?php foreach ($cabor as $c): ?>
                                    <option value="<?= $c['id_cabor'] ?>">
                                        <?= esc($c['kode_cabor'] ?? '') ?> <?= esc($c['nama_cabor']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <small class="text-muted">Ketik untuk mencari cabang olahraga</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Sertifikat (Opsional)</label>
                        <input type="file" name="sertifikat" accept=".pdf,.jpg,.jpeg,.png" 
                               class="form-control rounded-3 shadow-sm">
                        <small class="text-muted">Unggah file PDF atau gambar sertifikat (maks. 2MB)</small>
                    </div>

                    <input type="hidden" name="posisi" value="Pemandu Bakat">
                </div>

                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <a href="<?= site_url('admin/tenaga-olahraga/pemandu-bakat') ?>" 
                       class="btn btn-light rounded-pill shadow-sm px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill shadow-sm px-4">
                        <i class="bi bi-save2 me-1"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation')
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})();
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
