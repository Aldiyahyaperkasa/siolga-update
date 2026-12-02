<?= $this->extend('admin_cabor/layout') ?>
<?= $this->section('konten') ?>

<style>
  /* ============ WARNA KHAS DISPORA KUTIM ============ */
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

  .card {
    border-radius: 14px;
  }

  .card-header {
    background: linear-gradient(90deg, var(--dispora-blue), var(--dispora-orange));
  }

  .list-group-item.active {
    background: linear-gradient(90deg, var(--dispora-orange), var(--dispora-red));
    border-color: var(--dispora-orange);
    color: #fff;
    font-weight: 600;
  }

  .list-group-item-action:hover {
    background-color: var(--dispora-blue);
    color: #fff;
    transition: 0.3s;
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

  .form-label {
    color: var(--dispora-blue);
    font-weight: 600;
  }

  .list-group .badge i {
    font-size: 1rem;
  }
</style>

<div class="page-heading mb-4">
  <h3><i class="bi bi-pencil-square text-[#F44336]"></i> Edit Data Atlet</h3>
  <p class="text-muted">Perbarui data atlet melalui langkah-langkah berikut 🌿</p>
</div>

<div class="row">
  <!-- Sidebar Progress -->
  <div class="col-md-4 mb-3">
    <div class="list-group shadow-sm" id="progressSidebar">
      <a href="#" class="list-group-item list-group-item-action active" data-step="0">
        <i class="bi bi-person-fill me-2"></i> Data Pribadi
        <span class="badge bg-light text-danger float-end">
          <i class="bi bi-clock-history"></i>
        </span>
      </a>
      <a href="#" class="list-group-item list-group-item-action" data-step="1">
        <i class="bi bi-mortarboard-fill me-2"></i> Pendidikan
        <span class="badge bg-light text-danger float-end">
          <i class="bi bi-clock-history"></i>
        </span>
      </a>
    </div>
  </div>

  <!-- Form Wizard -->
  <div class="col-md-8">
    <div class="card shadow-sm border-0">
      <div class="card-header text-white fw-bold">
        Form Edit Atlet
      </div>
      <div class="card-body">
        <form id="wizardForm" action="<?= site_url('admin-cabor/atlet/update/' . $atlet['id_atlet']) ?>" method="post">
          <?= csrf_field() ?>

          <!-- STEP 1 -->
          <div class="step">
            <div class="mb-3">
              <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" name="nama_lengkap" value="<?= esc($atlet['nama_lengkap']) ?>" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
              <select name="gender" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="Laki-laki" <?= $atlet['gender'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="Perempuan" <?= $atlet['gender'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
              </select>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_lahir" value="<?= esc($atlet['tanggal_lahir']) ?>" class="form-control" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Nomor Tanding (Opsional)</label>
                <input type="text" name="nomor_tanding" value="<?= esc($atlet['nomor_tanding']) ?>" class="form-control">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Level</label>
              <select name="level" class="form-select" required>
                <option value="">-- Pilih Level --</option>
                <?php foreach ($levelList as $level): ?>
                  <option value="<?= $level ?>" <?= $atlet['level'] === $level ? 'selected' : '' ?>>
                    <?= $level ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="text-end">
              <button type="button" class="btn btn-dispora nextBtn rounded-pill px-4">
                Selanjutnya <i class="bi bi-arrow-right ms-1"></i>
              </button>
            </div>
          </div>

          <!-- STEP 2 -->
          <div class="step d-none">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Jenjang Pendidikan</label>
                <select name="jenjang" class="form-select">
                  <option value="">-- Pilih Jenjang --</option>
                  <option value="SD" <?= $atlet['jenjang'] == 'SD' ? 'selected' : '' ?>>SD</option>
                  <option value="SMP" <?= $atlet['jenjang'] == 'SMP' ? 'selected' : '' ?>>SMP</option>
                  <option value="SMA" <?= $atlet['jenjang'] == 'SMA' ? 'selected' : '' ?>>SMA</option>
                  <option value="D3" <?= $atlet['jenjang'] == 'D3' ? 'selected' : '' ?>>D3</option>
                  <option value="S1" <?= $atlet['jenjang'] == 'S1' ? 'selected' : '' ?>>S1</option>
                  <option value="S2" <?= $atlet['jenjang'] == 'S2' ? 'selected' : '' ?>>S2</option>
                  <option value="S3" <?= $atlet['jenjang'] == 'S3' ? 'selected' : '' ?>>S3</option>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Nama Sekolah / Institusi</label>
                <input type="text" name="nama_sekolah" value="<?= esc($atlet['nama_sekolah']) ?>" class="form-control">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Alamat Sekolah / Institusi</label>
              <textarea name="alamat_sekolah" class="form-control" rows="3"><?= esc($atlet['alamat_sekolah']) ?></textarea>
            </div>

            <div class="d-flex justify-content-between mt-4">
              <button type="button" class="btn btn-outline-secondary prevBtn rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali
              </button>
              <button type="submit" class="btn btn-dispora rounded-pill px-4">
                <i class="bi bi-save me-1"></i> Simpan Data
              </button>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>

<!-- JS Wizard Navigation -->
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

  // Cegah Enter men-submit form sebelum step terakhir
  const form = document.getElementById('wizardForm');
  form.addEventListener('keypress', function (e) {
    if (e.key === 'Enter' && currentStep < steps.length - 1) {
      e.preventDefault();
      const nextBtn = steps[currentStep].querySelector('.nextBtn');
      if (nextBtn) nextBtn.click();
    }
  });

  sidebarItems.forEach(item => item.addEventListener('click', e => e.preventDefault()));
  showStep(currentStep);
</script>

<?= $this->endSection() ?>
