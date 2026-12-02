<?= $this->extend('admin/layout') ?>
<?= $this->section('konten') ?>

<div class="page-heading mb-4">
  <h3><i class="bi bi-person-plus-fill text-success"></i> Tambah Tenaga Olahraga</h3>
  <p class="text-muted">Isi data tenaga olahraga secara bertahap melalui langkah-langkah di bawah ini</p>
</div>

<div class="row">
  <!-- Sidebar Progress -->
  <div class="col-md-4 mb-3">
    <div class="list-group shadow-sm" id="progressSidebar">
      <a href="#" class="list-group-item list-group-item-action active" data-step="0">
        <i class="bi bi-person-fill me-2"></i> Data Pribadi
        <span class="badge bg-light text-danger float-end"><i class="bi bi-clock-history"></i></span>
      </a>
      <a href="#" class="list-group-item list-group-item-action" data-step="1">
        <i class="bi bi-briefcase-fill me-2"></i> Detail Pekerjaan
        <span class="badge bg-light text-danger float-end"><i class="bi bi-clock-history"></i></span>
      </a>
      <a href="#" class="list-group-item list-group-item-action" data-step="2">
        <i class="bi bi-award-fill me-2"></i> Kualifikasi & Sertifikasi
        <span class="badge bg-light text-danger float-end"><i class="bi bi-clock-history"></i></span>
      </a>
    </div>
  </div>

  <!-- Form Wizard -->
  <div class="col-md-8">
    <div class="card shadow-sm border-0">
      <div class="card-header bg-success text-white fw-bold">
        Form Tenaga Olahraga
      </div>
      <div class="card-body">
        <form action="<?= site_url('admin/tenaga-olahraga/store') ?>" method="post" id="wizardForm" novalidate>

          <!-- Step 1 -->
          <div class="step" id="step0">
            <h5 class="m-3 text-success"><i class="bi bi-person-lines-fill me-2"></i> Langkah 1: Data Pribadi</h5>
            <div class="mb-3">
              <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
              <input type="text" name="nama_lengkap" class="form-control" required>
              <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
            </div>
            <div class="mb-3">
              <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
              <select name="jenis_kelamin" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
              </select>
              <div class="invalid-feedback">Jenis kelamin wajib dipilih.</div>
            </div>
            <div class="mb-3">
              <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
              <input type="date" name="tanggal_lahir" class="form-control" required>
              <div class="invalid-feedback">Tanggal lahir wajib diisi.</div>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control">
            </div>
            <div class="mb-3">
              <label class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
              <input type="text" name="no_telepon" class="form-control" required>
              <div class="invalid-feedback">Nomor telepon wajib diisi.</div>
            </div>
            <div class="text-end">
              <button type="button" class="btn btn-success nextBtn">Lanjut <i class="bi bi-arrow-right-circle"></i></button>
            </div>
          </div>

          <!-- Step 2 -->
          <div class="step d-none" id="step1">
            <h5 class="m-3 text-success"><i class="bi bi-briefcase-fill me-2"></i> Langkah 2: Detail Pekerjaan</h5>
            <div class="mb-3">
              <label class="form-label">Nama Organisasi/Club  <span class="text-danger">*</span> </label>
              <input type="text" name="nama_organisasi" class="form-control" required>
              <div class="invalid-feedback">Nama Organisasi/Club wajib diisi.</div>              
            </div>
            <div class="mb-3">
              <label class="form-label">Periode  <span class="text-danger">*</span> </label>
              <input type="text" name="periode" class="form-control" required>
              <div class="invalid-feedback">Periode wajib diisi.</div>
            </div>
            <div class="mb-3">
              <label class="form-label">Posisi  <span class="text-danger">*</span> </label>
              <select name="posisi" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="Asisten Pelatih">Asisten Pelatih</option>
                <option value="Pelatih">Pelatih</option>
                <option value="Fisioterapis">Fisioterapis</option>
                <option value="Lainnya">Lainnya</option>
              </select>
              <div class="invalid-feedback">Posisi wajib diisi.</div>

            </div>
            <div class="mb-3">
              <label class="form-label">Spesialisasi  <span class="text-danger">*</span> </label>
              <select name="spesialisasi" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="Basket">Basket</option>
                <option value="Voli">Voli</option>
                <option value="Sepak Bola">Sepak Bola</option>
                <option value="Lainnya">Lainnya</option>
              </select>
              <div class="invalid-feedback">Spesialisasi wajib diisi.</div>

            </div>
            <div class="mb-3">
              <label class="form-label">Lokasi Kerja  <span class="text-danger">*</span> </label>
              <input type="text" name="lokasi_kerja" class="form-control" required>
              <div class="invalid-feedback">Lokasi Kerja wajib diisi.</div>

            </div>
            <div class="d-flex justify-content-between">
              <button type="button" class="btn btn-outline-secondary prevBtn"><i class="bi bi-arrow-left-circle"></i> Kembali</button>
              <button type="button" class="btn btn-success nextBtn">Lanjut <i class="bi bi-arrow-right-circle"></i></button>
            </div>
          </div>

          <!-- Step 3 -->
          <div class="step d-none" id="step2">
            <h5 class="m-3 text-success"><i class="bi bi-award-fill me-2"></i> Langkah 3: Kualifikasi & Sertifikasi</h5>
            <div class="mb-3">
              <label class="form-label">Kualifikasi Pendidikan  <span class="text-danger">*</span></label>
              <select name="kualifikasi" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="S1 Olahraga">S1 Olahraga</option>
                <option value="Sertifikasi">Sertifikasi</option>
                <option value="Vokasi">Vokasi</option>
                <option value="Lainnya">Lainnya</option>
              </select>
              <div class="invalid-feedback">Kualifikasi Pendidikan wajib diisi.</div>

            </div>
            <div class="mb-3">
              <label class="form-label">Sertifikasi <span class="text-danger">*</span> </label>
              <select name="sertifikasi" class="form-select" required>
                <option value="">-- Pilih --</option>
                <option value="Internasional">Internasional</option>
                <option value="Nasional">Nasional</option>
                <option value="Lainnya">Lainnya</option>
              </select>
              <div class="invalid-feedback">Sertifikasi wajib diisi.</div>

            </div>
            <div class="mb-3">
              <label class="form-label">Tanggal Sertifikasi<span class="text-danger">*</span>  </label>
              <input type="date" name="tanggal_sertifikasi" class="form-control" required>
              <div class="invalid-feedback">Tanggal Sertifikasi wajib diisi.</div>

            </div>
            <div class="d-flex justify-content-between">
              <button type="button" class="btn btn-outline-secondary prevBtn"><i class="bi bi-arrow-left-circle"></i> Kembali</button>
              <button type="submit" class="btn btn-success">Simpan <i class="bi bi-check2-circle"></i></button>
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
    sidebarItems.forEach((li, i) => {
      li.classList.toggle('active', i === index);
    });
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

  sidebarItems.forEach(item => {
    item.addEventListener('click', e => e.preventDefault());
  });

  showStep(currentStep);
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("wizardForm");

    // Event submit
    form.addEventListener("submit", function (event) {
        if (!form.checkValidity()) {
            event.preventDefault(); // stop submit
            event.stopPropagation();
        }

        form.classList.add("was-validated"); // aktifkan feedback bootstrap
    });

    // Navigasi Next & Prev
    document.querySelectorAll(".nextBtn").forEach(btn => {
        btn.addEventListener("click", function () {
            const currentStep = this.closest(".step");
            const inputs = currentStep.querySelectorAll("input, select, textarea");

            let valid = true;
            inputs.forEach(input => {
                if (!input.checkValidity()) {
                    valid = false;
                    input.classList.add("is-invalid");
                } else {
                    input.classList.remove("is-invalid");
                }
            });

            if (valid) {
                // pindah step kalau valid
                currentStep.classList.add("d-none");
                currentStep.nextElementSibling.classList.remove("d-none");
            }
        });
    });

    document.querySelectorAll(".prevBtn").forEach(btn => {
        btn.addEventListener("click", function () {
            const currentStep = this.closest(".step");
            currentStep.classList.add("d-none");
            currentStep.previousElementSibling.classList.remove("d-none");
        });
    });
});
</script>


<?= $this->endSection() ?>
