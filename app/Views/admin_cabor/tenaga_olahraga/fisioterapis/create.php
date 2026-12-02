<?= $this->extend('admin_cabor/layout') ?>
<?= $this->section('konten') ?>

<div class="page-heading mb-4">
    <h3 class="fw-bold text-dark">
        <i class="bi bi-person-plus-fill text-primary me-2"></i> Tambah Fisioterapis
    </h3>
    <p class="text-muted">Lengkapi data Fisioterapis dengan benar untuk didaftarkan dalam sistem.</p>
</div>

<div class="page-content">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="<?= site_url('admin-cabor/tenaga-olahraga/fisioterapis/save') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row g-3">
                    <!-- Nama Lengkap -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control rounded-3 shadow-sm" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <!-- Tanggal Lahir -->
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control rounded-3 shadow-sm" required>
                    </div>

                    <!-- Gender -->
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Jenis Kelamin</label>
                        <select name="gender" class="form-select rounded-3 shadow-sm" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <!-- Level -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Level</label>
                        <select name="level" class="form-select rounded-3 shadow-sm" required>
                            <option value="">-- Pilih Level --</option>
                            <?php foreach ($levelList as $level): ?>
                                <option value="<?= $level ?>"><?= $level ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Cabang Olahraga -->
                    <!--<div class="col-md-4">-->
                    <!--    <label class="form-label fw-semibold">Cabang Olahraga</label>-->
                    <!--    <input type="text" value="<?=  esc(session()->get('nama_cabor')) ?>" class="form-control rounded-3 shadow-sm bg-light" readonly>-->
                    <!--    <small class="text-muted">Otomatis sesuai cabor admin yang login</small>-->
                    <!--</div>-->
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Asal / Alamat</label>
                        <textarea name="asal" class="form-control rounded-3 shadow-sm"
                                  placeholder="Masukkan alamat asal fisioterapis" required></textarea>
                    </div>                    

                    <!-- Sertifikat -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Sertifikat (Opsional)</label>
                        <input type="file" name="sertifikat" accept=".pdf,.jpg,.jpeg,.png" class="form-control rounded-3 shadow-sm">
                        <small class="text-muted">Unggah file PDF atau gambar sertifikat (maks. 2MB)</small>
                    </div>

                    <!-- Posisi (hidden agar fix Fisioterapis) -->
                    <input type="hidden" name="posisi" value="Fisioterapis">
                </div>

                <!-- Tombol Aksi -->
                <div class="mt-4 d-flex justify-content-between align-items-center">
                    <a href="<?= site_url('admin-cabor/tenaga-olahraga/fisioterapis') ?>" class="btn btn-light rounded-pill shadow-sm px-4">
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

<?= $this->endSection() ?>
