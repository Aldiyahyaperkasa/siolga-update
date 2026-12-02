<?= $this->extend('admin/layout') ?>
<?= $this->section('konten') ?>

<style>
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
    color: #fff;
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
  <h3><i class="bi bi-pencil-square text-primary"></i> Edit Data Club</h3>
  <p class="text-muted">Perbarui informasi club secara lengkap 🌿</p>
</div>

<div class="row">
  <!-- Sidebar Progress -->
  <div class="col-md-4 mb-3">
    <div class="list-group shadow-sm" id="progressSidebar">
      <a href="#" class="list-group-item list-group-item-action active" data-step="0">
        <i class="bi bi-building me-2"></i> Data Club
        <span class="badge bg-light text-danger float-end"><i class="bi bi-clock-history"></i></span>
      </a>
      <a href="#" class="list-group-item list-group-item-action" data-step="1">
        <i class="bi bi-person-badge-fill me-2"></i> Manajemen & Pelatih
        <span class="badge bg-light text-danger float-end"><i class="bi bi-clock-history"></i></span>
      </a>
      <a href="#" class="list-group-item list-group-item-action" data-step="2">
        <i class="bi bi-people-fill me-2"></i> Detail Anggota & Tim
        <span class="badge bg-light text-danger float-end"><i class="bi bi-clock-history"></i></span>
      </a>
    </div>
  </div>

  <!-- Form Wizard -->
  <div class="col-md-8">
    <div class="card shadow-sm border-0">
      <div class="card-header fw-bold">
        Form Edit Club
      </div>
      <div class="card-body">
        <form id="wizardForm" action="<?= site_url('admin/club/update/'.$club['id_club']) ?>" method="post" novalidate>
          <?= csrf_field() ?>

          <!-- STEP 1: Data Club -->
          <div class="step">
            <div class="mb-3">
              <label class="form-label">Nama Club <span class="text-danger">*</span></label>
              <input type="text" name="nama_club" class="form-control" value="<?= esc($club['nama_club']) ?>" required>
            </div>
            <div class="row">
              <!--<div class="col-md-6 mb-3">-->
              <!--  <label class="form-label">Email <span class="text-danger">*</span></label>-->
              <!--  <input type="email" name="email" class="form-control" value=" 
                
                " required>-->
              <!--</div>-->
              <div class="col-md-6 mb-3">
                <label class="form-label">Tempat Latihan</label>
                <input type="text" name="tempat_latihan" class="form-control"
                       value="<?= esc($club['tempat_latihan']) ?>">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control" value="<?= esc($club['no_telepon']) ?>">
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Website</label>
                <input type="text" name="website" class="form-control" value="<?= esc($club['website']) ?>">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Berdiri</label>
                <input type="date" name="tanggal_berdiri" class="form-control" value="<?= esc($club['tanggal_berdiri']) ?>">
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Alamat</label>
              <textarea name="alamat" class="form-control" rows="3"><?= esc($club['alamat']) ?></textarea>
            </div>
            <div class="text-end">
              <button type="button" class="btn btn-dispora nextBtn">
                Selanjutnya <i class="bi bi-arrow-right ms-1"></i>
              </button>
            </div>
          </div>

          <!-- STEP 2: Manajemen & Pelatih -->
          <div class="step d-none">
            <div class="mb-3">
              <label class="form-label">Nama Pemilik</label>
              <input type="text" name="nama_pemilik" class="form-control" value="<?= esc($club['nama_pemilik']) ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Nama Manajer</label>
              <input type="text" name="nama_manajer" class="form-control" value="<?= esc($club['nama_manajer']) ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Nama Pelatih</label>
              <input type="text" name="nama_pelatih" class="form-control" value="<?= esc($club['nama_pelatih']) ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Cabang Utama</label>
              <select name="id_cabor_utama" class="form-select" required>
                <option value="">-- Pilih Cabang --</option>
                <?php foreach ($cabor as $row): ?>
                <option value="<?= $row['id_cabor'] ?>" <?= $club['id_cabor_utama'] == $row['id_cabor'] ? 'selected' : '' ?>>
                  <?= esc($row['nama_cabor']) ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="d-flex justify-content-between">
              <button type="button" class="btn btn-outline-secondary prevBtn">
                <i class="bi bi-arrow-left me-1"></i> Kembali
              </button>
              <button type="button" class="btn btn-dispora nextBtn">
                Selanjutnya <i class="bi bi-arrow-right ms-1"></i>
              </button>
            </div>
          </div>

          <!-- STEP 3: Detail Anggota & Tim -->
          <div class="step d-none">
            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="form-label">Jumlah Anggota Aktif</label>
                <input type="number" name="jumlah_anggota_aktif" class="form-control" value="<?= esc($club['jumlah_anggota_aktif']) ?>">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Jumlah Pelatih</label>
                <input type="number" name="jumlah_pelatih" class="form-control" value="<?= esc($club['jumlah_pelatih']) ?>">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Jumlah Tim</label>
                <input type="number" name="jumlah_tim" class="form-control" value="<?= esc($club['jumlah_tim']) ?>">
              </div>
            </div>
            <div class="d-flex justify-content-between">
              <button type="button" class="btn btn-outline-secondary prevBtn">
                <i class="bi bi-arrow-left me-1"></i> Kembali
              </button>
              <button type="submit" class="btn btn-dispora">
                Simpan Perubahan <i class="bi bi-check2-circle ms-1"></i>
              </button>
            </div>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>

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
      if (input.hasAttribute('required') && !input.value) {
        input.classList.add('is-invalid');
        valid = false;
      } else {
        input.classList.remove('is-invalid');
      }
    });
    return valid;
  }

  document.querySelectorAll('.nextBtn').forEach(btn => {
    btn.addEventListener('click', () => {
      if (validateStep(currentStep)) {
        sidebarItems[currentStep].querySelector("span.badge i").className = "bi bi-check-circle-fill text-success";
        if (currentStep < steps.length - 1) showStep(currentStep + 1);
      }
    });
  });

  document.querySelectorAll('.prevBtn').forEach(btn => {
    btn.addEventListener('click', () => {
      if (currentStep > 0) showStep(currentStep - 1);
    });
  });

  sidebarItems.forEach(item => item.addEventListener('click', e => e.preventDefault()));

  // Tombol Enter maju step
  document.getElementById('wizardForm').addEventListener('keypress', function(e) {
    if (e.key === 'Enter' && currentStep < steps.length - 1) {
      e.preventDefault();
      const nextBtn = steps[currentStep].querySelector('.nextBtn');
      if (nextBtn) nextBtn.click();
    }
  });

  showStep(currentStep);
</script>

<?= $this->endSection() ?>
