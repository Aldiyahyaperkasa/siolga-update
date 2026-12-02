<?= $this->extend('admin_cabor/layout') ?>
<?= $this->section('konten') ?>

<style>
    /* 🎨 Palet Warna Dispora Kutim */
    :root {
        --dispora-blue: #2F3A8C;
        --dispora-orange: #FF6B00;
        --dispora-red: #F44336;
        --dispora-green: #4CAF50;
    }

    .page-heading h3 {
        color: var(--dispora-blue);
        font-weight: 700;
    }

    .list-group-item.active {
        background: linear-gradient(90deg, var(--dispora-orange), var(--dispora-red));
        border: none;
        color: #fff;
        font-weight: 600;
    }

    .list-group-item-action:hover {
        background-color: var(--dispora-blue);
        color: #fff;
        transition: 0.3s;
    }

    .card {
        border-radius: 14px;
    }

    .card-header {
        background: linear-gradient(90deg, var(--dispora-blue), var(--dispora-orange));
        color: #fff;
        font-weight: 600;
    }

    .form-label {
        color: var(--dispora-blue);
        font-weight: 600;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--dispora-orange);
        box-shadow: 0 0 0 0.2rem rgba(255, 107, 0, 0.25);
    }

    .btn-dispora {
        background: linear-gradient(90deg, var(--dispora-blue), var(--dispora-orange));
        color: #fff;
        font-weight: 600;
        border: none;
    }

    .btn-dispora:hover {
        background: linear-gradient(90deg, var(--dispora-orange), var(--dispora-red));
        color: #fff;
    }

    .btn-outline-secondary:hover {
        background-color: var(--dispora-blue);
        border-color: var(--dispora-blue);
        color: #fff;
    }

    .badge i {
        font-size: 1rem;
    }
</style>

<div class="page-heading mb-4">
    <h3><i class="bi bi-building-fill text-danger"></i> Tambah Club Baru</h3>
    <p class="text-muted">Isi data club secara bertahap dengan form di bawah ini 🏆</p>
</div>

<div class="row">
    <!-- Sidebar Progress -->
    <div class="col-md-4 mb-3">
        <div class="list-group shadow-sm" id="progressSidebar">
            <a href="#" class="list-group-item list-group-item-action active" data-step="0">
                <i class="bi bi-info-circle-fill me-2"></i> Informasi Club
                <span class="badge bg-light text-danger float-end">
                    <i class="bi bi-clock-history"></i>
                </span>
            </a>
            <a href="#" class="list-group-item list-group-item-action" data-step="1">
                <i class="bi bi-people-fill me-2"></i> Manajemen & Tim
                <span class="badge bg-light text-danger float-end">
                    <i class="bi bi-clock-history"></i>
                </span>
            </a>
        </div>
    </div>

    <!-- Form Wizard -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header">Form Tambah Club</div>
            <div class="card-body">
                <form id="wizardForm" action="<?= site_url('admin-cabor/club/store') ?>" method="post">
                    <?= csrf_field() ?>

                    <!-- STEP 1 -->
                    <div class="step">
                        <div class="mb-3">
                            <label class="form-label">Nama Club <span class="text-danger">*</span></label>
                            <input type="text" name="nama_club" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tempat Latihan <small class="text-muted">(opsional)</small></label>
                            <input type="text" name="tempat_latihan" class="form-control">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                <input type="text" name="no_telepon" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Website <small class="text-muted">(opsional)</small></label>
                                <input type="text" name="website" class="form-control" placeholder="https://...">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Berdiri <small class="text-muted">(opsional)</small></label>
                                <input type="date" name="tanggal_berdiri" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Alamat Club<small class="text-muted">(opsional)</small></label>
                                <input type="text" name="alamat" class="form-control">
                            </div>
                        </div>

                        <div class="text-end">
                            <!-- ✅ type="button" agar tidak submit -->
                            <button type="button" class="btn btn-dispora nextBtn rounded-pill px-4">
                                Selanjutnya <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 2 -->
                    <div class="step d-none">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Pemilik</label>
                                <input type="text" name="nama_pemilik" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Manajer</label>
                                <input type="text" name="nama_manajer" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Pelatih</label>
                                <input type="text" name="nama_pelatih" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jumlah Tim</label>
                                <input type="number" name="jumlah_tim" class="form-control" min="0">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jumlah Anggota Aktif</label>
                                <input type="number" name="jumlah_anggota_aktif" class="form-control" min="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jumlah Pelatih</label>
                                <input type="number" name="jumlah_pelatih" class="form-control" min="0">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-secondary prevBtn rounded-pill px-4">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </button>
                            <div>
                                <button type="reset" class="btn btn-warning rounded-pill px-4 me-2">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                                </button>
                                <!-- ✅ tombol submit hanya di step terakhir -->
                                <button type="submit" class="btn btn-dispora rounded-pill px-4">
                                    <i class="bi bi-save me-1"></i> Simpan Data
                                </button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<!-- 🧠 JS Wizard Navigation -->
<script>
    const steps = document.querySelectorAll('.step');
    const sidebarItems = document.querySelectorAll('#progressSidebar a');
    let currentStep = 0;

    function showStep(index) {
        steps.forEach((s, i) => s.classList.toggle('d-none', i !== index));
        sidebarItems.forEach((li, i) => li.classList.toggle('active', i === index));
        currentStep = index;
    }

    function validateStep(stepIndex) {
        const inputs = steps[stepIndex].querySelectorAll("input, select, textarea");
        let valid = true;
        inputs.forEach(input => {
            if (!input.checkValidity()) {
                input.classList.add("is-invalid");
                valid = false;
            } else {
                input.classList.remove("is-invalid");
            }
        });
        return valid;
    }

    document.querySelectorAll('.nextBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            if (validateStep(currentStep)) {
                sidebarItems[currentStep].querySelector("span.badge i").className =
                    "bi bi-check-circle-fill text-success";
                if (currentStep < steps.length - 1) showStep(currentStep + 1);
            }
        });
    });

    document.querySelectorAll('.prevBtn').forEach(btn => {
        btn.addEventListener('click', () => {
            if (currentStep > 0) showStep(currentStep - 1);
        });
    });

    // ✅ Mencegah Enter men-submit form sebelum step terakhir
    document.getElementById('wizardForm').addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && currentStep < steps.length - 1) {
            e.preventDefault();
            document.querySelector('.nextBtn').click();
        }
    });

    sidebarItems.forEach(item => item.addEventListener('click', e => e.preventDefault()));
    showStep(currentStep);
</script>

<?= $this->endSection() ?>
