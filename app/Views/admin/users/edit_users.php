<?= $this->extend('admin/layout') ?>
<?= $this->section('konten') ?>
<style>
.password-toggle {
    position: absolute;
    top: 50%;
    right: 16px;
    transform: translateY(-50%);
    cursor: pointer;
    color: #adb5bd;
    font-size: 1.25rem;
    transition: all 0.2s ease;
}

.password-toggle:hover {
    color: #0d6efd;
    transform: translateY(-50%) scale(1.1);
}

.password-toggle.active {
    color: #0d6efd;
}

.form-control:focus {
    box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.25);
}
</style>

<div class="page-heading mb-4">
    <h3 class="fw-bold text-dark">
        <i class="bi bi-pencil-square text-info me-2"></i> Edit User
    </h3>
    <p class="text-muted">Perbarui data akun pengguna</p>
</div>

<div class="page-content">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form action="<?= base_url('admin/users/update/' . $user['id_user']) ?>" method="post">
                <?= csrf_field() ?>

                <div class="row g-3">

                    <!-- Nama Lengkap -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text"
                               name="nama_lengkap"
                               class="form-control"
                               value="<?= esc($user['nama_lengkap']) ?>"
                               required>
                    </div>

                    <!-- Username -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text"
                               name="username"
                               class="form-control"
                               value="<?= esc($user['username']) ?>"
                               required>
                    </div>

                    <!-- Password -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Password</label>
                    
                        <div class="position-relative">
                            <input
                                type="password"
                                name="password"
                                id="passwordInput"
                                class="form-control form-control-lg pe-5"
                                required
                                placeholder="Masukkan password"
                            >
                    
                            <span
                                class="password-toggle"
                                id="togglePassword"
                                title="Lihat password"
                            >
                                <i class="bi bi-eye-slash" id="eyeIcon"></i>
                            </span>
                        </div>
                    </div>

                    <!-- Role -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Role</label>
                        <select name="role" class="form-select" id="roleSelect" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="admin_cabor" <?= $user['role'] === 'admin_cabor' ? 'selected' : '' ?>>Admin Cabor</option>
                            <option value="admin_berita" <?= $user['role'] === 'admin_berita' ? 'selected' : '' ?>>Admin Berita</option>
                        </select>
                    </div>

                    <!-- Cabang Olahraga -->
                    <div class="col-md-6"
                         id="caborField"
                         style="<?= $user['role'] === 'admin_cabor' ? '' : 'display:none;' ?>">
                        <label class="form-label fw-semibold">
                            Cabang Olahraga <small class="text-muted">(khusus Admin Cabor)</small>
                        </label>
                        <select name="id_cabor" class="form-select">
                            <option value="">-- Pilih Cabor --</option>
                            <?php foreach ($cabors as $c): ?>
                                <option value="<?= $c['id_cabor'] ?>"
                                    <?= ($user['id_cabor'] == $c['id_cabor']) ? 'selected' : '' ?>>
                                    <?= esc($c['nama_cabor']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                </div>

                <div class="mt-4 d-flex justify-content-between">
                    <a href="<?= base_url('admin/users') ?>" class="btn btn-secondary rounded-pill">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <i class="bi bi-save me-1"></i> Update
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const roleSelect = document.getElementById('roleSelect');
    const caborField = document.getElementById('caborField');

    roleSelect.addEventListener('change', function () {
        if (this.value === 'admin_cabor') {
            caborField.style.display = 'block';
        } else {
            caborField.style.display = 'none';
        }
    });
});
</script>

<!-- fitur hide and show pw -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('passwordInput');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        eyeIcon.classList.toggle('bi-eye');
        eyeIcon.classList.toggle('bi-eye-slash');

        togglePassword.classList.toggle('active', isPassword);
    });

});
</script>

<?= $this->endSection() ?>
