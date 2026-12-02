<?= $this->extend('admin/layout') ?>
<?= $this->section('konten') ?>

<style>
/* === Filter Panel (Dispora Kutai Timur Style) === */
.filter-panel {
  background: #fff;
  border: 1px solid #e0e0e0;
  border-radius: 10px;
  padding: 20px 24px;
  margin-bottom: 25px;
  box-shadow: 0 2px 8px rgba(47, 58, 140, 0.08);
  font-family: 'Segoe UI', sans-serif;
}

.filter-row {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-end;
  gap: 18px;
}

.filter-field {
  flex: 1;
  min-width: 230px;
}

.filter-field label {
  display: block;
  font-weight: 600;
  color: #2F3A8C;
  font-size: 0.9rem;
  margin-bottom: 6px;
}

/* Input pencarian */
.search-box {
  display: flex;
  align-items: center;
  border: 1px solid #c5c5e0;
  border-radius: 8px;
  padding: 6px 10px;
  background: #fafbff;
  transition: all 0.25s ease;
}

.search-box i {
  color: #2F3A8C;
  margin-right: 8px;
  font-size: 14px;
}

.search-box input {
  border: none;
  outline: none;
  flex: 1;
  background: transparent;
  font-size: 0.9rem;
  color: #333;
}

.search-box input::placeholder {
  color: #999;
}

.search-box:focus-within {
  border-color: #2F3A8C;
  box-shadow: 0 0 0 3px rgba(47, 58, 140, 0.15);
}

/* Dropdown */
select {
  width: 100%;
  border: 1px solid #c5c5e0;
  border-radius: 8px;
  padding: 6px 10px;
  font-size: 0.9rem;
  background-color: #fafbff;
  color: #333;
  transition: all 0.25s ease;
}

select:focus {
  border-color: #2F3A8C;
  box-shadow: 0 0 0 3px rgba(47, 58, 140, 0.15);
  outline: none;
}

/* Tombol */
.filter-actions {
  display: flex;
  gap: 10px;
  align-items: center;
}

.btn-blue {
  
    background: linear-gradient(90deg, #2F3A8C 0%, #FF6B00 100%);

  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 8px 18px;
  font-size: 0.9rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.25s ease;
}

.btn-blue:hover {
  background: #2F3A8C;
  color: #fff;
  transform: translateY(-1px);
}

.btn-outline {
  background: transparent;
  border: 1px solid #2F3A8C;
  color: #2F3A8C;
  border-radius: 8px;
  padding: 8px 18px;
  font-size: 0.9rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.25s ease;
  text-decoration: none;
}

.btn-outline:hover {
  background: #FF7F00;
  border-color: #FF7F00;
  color: #fff;
  transform: translateY(-1px);
}

/* Responsif */
@media (max-width: 768px) {
  .filter-row {
    flex-direction: column;
    align-items: stretch;
  }

  .filter-actions {
    justify-content: flex-start;
  }
}

    td {
        color: #000 !important;
    }
</style>

<div class="page-heading mb-4">
    <h3 class="fw-bold text-dark">
        <i class="bi bi-people-fill text-primary me-2"></i> Data Users
    </h3>
    <p class="text-muted">Manajemen akun pengguna sistem SI-OLGA</p>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12">

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= session()->getFlashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="get" class="filter-panel">
                <div class="filter-row">
                    <div class="filter-field">
                    <label for="search">Pencarian</label>
                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="search" name="search" value="<?= esc($search) ?>"
                            placeholder="Cari nama, username, atau email...">
                    </div>
                    </div>

                    <div class="filter-field">
                    <label for="role">Role</label>
                    <select id="role" name="role">
                        <option value="">-- Semua Role --</option>
                        <option value="superadmin" <?= ($selectedRole == 'superadmin') ? 'selected' : '' ?>>Superadmin</option>
                        <option value="admin" <?= ($selectedRole == 'admin') ? 'selected' : '' ?>>Admin</option>
                        <option value="admin_cabor" <?= ($selectedRole == 'admin_cabor') ? 'selected' : '' ?>>Admin Cabor</option>
                    </select>
                    </div>

                    <div class="filter-actions">
                    <button type="submit" class="btn-blue">
                        <i class="bi bi-funnel me-1"></i> Terapkan
                    </button>
                    <a href="<?= site_url('admin/users') ?>" class="btn-outline">
                        <i class="bi bi-arrow-repeat me-1"></i> Reset
                    </a>
                    </div>
                </div>
            </form>




            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-list-task text-success me-2"></i> Daftar Users
                    </h5>
                    <a href="<?= site_url('admin/users/create') ?>" class="btn btn-sm btn-primary rounded-pill shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i> Tambah User
                    </a>
                </div>

                <div class="card-body mt-4">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th class="text-start">Nama Lengkap</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Cabang Olahraga</th>
                                    <th style="width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($users)): ?>
                                <?php
                                    $perPage     = $pager->getPerPage('users') ?? 10;
                                    $currentPage = $pager->getCurrentPage('users');
                                    $no = 1 + ($perPage * ($currentPage - 1));
                                    foreach ($users as $u):
                                ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td class="text-start fw-medium"><?= esc($u['nama_lengkap']); ?></td>
                                            <td><?= esc($u['username']); ?></td>
                                            <td><?= esc($u['email'] ?? '-'); ?></td>
                                            <td>
                                                <?php if ($u['role'] == 'superadmin'): ?>
                                                    <span class="badge bg-danger rounded-pill px-3">Superadmin</span>
                                                <?php elseif ($u['role'] == 'admin'): ?>
                                                    <span class="badge bg-primary rounded-pill px-3">Admin</span>
                                                <?php elseif ($u['role'] == 'admin_cabor'): ?>
                                                    <span class="badge bg-success rounded-pill px-3">Admin Cabor</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary rounded-pill px-3"><?= esc($u['role']); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $u['nama_cabor'] ?? '-'; ?></td>
                                            <td>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="<?= site_url('admin/users/edit/' . $u['id_user']) ?>"
                                                       class="btn btn-sm btn-outline-info rounded-circle"
                                                       data-bs-toggle="tooltip" title="Edit">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>                                            
                                                    <a href="<?= site_url('admin/users/delete/'.$u['id_user']) ?>" 
                                                       onclick="return confirm('Yakin ingin menghapus user ini?')" 
                                                       class="btn btn-sm btn-outline-danger rounded-circle" 
                                                       data-bs-toggle="tooltip" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox me-2"></i> Belum ada data user
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>                      
                    </div>

                    <div class="mt-3 d-flex justify-content-center">
                        <?= $pager->links('users', 'users_pagination') ?>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>

<script>
    // Tooltip Bootstrap untuk ikon aksi
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>

<?= $this->endSection() ?>
