<?= $this->extend('admin/layout') ?>
<?= $this->section('konten') ?>
<style>
td {
    color: #000 !important;
}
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
    font-weight: 600; 
    color: #2F3A8C; 
    font-size: 0.9rem; 
    margin-bottom: 6px; 
}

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
}
.search-box input { 
    border: none; 
    outline: none; 
    flex: 1; 
    background: transparent; 
    font-size: 0.9rem; 
}

select {
    width: 100%; border: 1px solid #c5c5e0;
    border-radius: 8px; padding: 6px 10px;
    font-size: 0.9rem; background-color: #fafbff;
}
select:focus { 
    border-color: #2F3A8C; 
    box-shadow: 0 0 0 3px rgba(47,58,140,0.15); 
    outline: none; 
}

.filter-actions { 
    display: 
    flex; gap: 10px; 
    align-items: center; 
}
.btn-blue {
    background: linear-gradient(90deg, #2F3A8C 0%, #FF6B00 100%);
    color: #fff; 
    border: none; 
    border-radius: 8px;
    padding: 8px 18px; 
    font-weight: 600; 
    cursor: pointer;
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
    font-weight: 600;
    cursor: pointer; 
    transition: all 0.25s ease; 
    text-decoration: none;
}
.btn-outline:hover { 
    background: #FF7F00; 
    color: #fff; 
    border-color: #FF7F00; 
}

@media (max-width: 768px) { 
    .filter-row { 
        flex-direction: column; 
    } 
}
</style>
<div class="page-heading mb-4">
    <h3 class="fw-bold text-dark">
        <i class="bi bi-building text-primary me-2"></i> Data Club
    </h3>
    <p class="text-muted">Manajemen data club yang terdaftar dalam sistem</p>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12">
            <form method="get" action="<?= base_url('admin/club') ?>" class="filter-panel mb-4">
                <div class="filter-row">
            
                    <!-- Pencarian -->
                    <div class="filter-field">
                        <label for="search">Pencarian</label>
                        <div class="search-box">
                            <i class="bi bi-search"></i>
                            <input type="text" name="search" id="search" value="<?= esc($search ?? '') ?>" placeholder="Cari nama club / pemilik...">
                        </div>
                    </div>
            
                    <!-- Filter Cabor -->
                    <div class="filter-field">
                        <label for="cabor">Cabang Olahraga</label>
                        <select name="cabor" class="form-select">
                            <option value="">-- Semua Cabang Olahraga --</option>
                            <?php foreach ($caborList as $cb): ?>
                                <option value="<?= $cb['id_cabor'] ?>" <?= ($caborFilter ?? '') == $cb['id_cabor'] ? 'selected' : '' ?>>
                                    <?= esc($cb['kode_cabor']) ?> - <?= esc($cb['nama_cabor']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
            
                    <div class="filter-actions">
                        <button type="submit" class="btn-blue"><i class="bi bi-funnel me-1"></i> Terapkan</button>
                        <a href="<?= site_url('admin/club') ?>" class="btn-outline"><i class="bi bi-arrow-repeat me-1"></i> Reset</a>
                    </div>
            
                </div>
            </form>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= session()->getFlashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-list-task text-success me-2"></i> Daftar Club
                    </h5>
                    <a href="<?= site_url('admin/club/create') ?>" class="btn btn-sm btn-primary rounded-pill shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Club
                    </a>
                </div>

                <div class="card-body mt-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th class="text-start">Nama Club</th>
                                    <!--<th>Email</th>-->
                                    <th>Tempat Latihan</th>
                                    <th>No. Telepon</th>
                                    <th>Cabang Utama</th>
                                    <th>Jumlah Anggota</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($club)): ?>
                                    <?php
                                        $perPage     = $pager->getPerPage('club') ?? 10;
                                        $currentPage = $pager->getCurrentPage('club');
                                        $no = 1 + ($perPage * ($currentPage - 1));

                                        foreach ($club as $row):
                                    ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td class="text-start fw-medium"><?= esc($row['nama_club']); ?></td>
                                        <?php /*
                                            <td>
                                                <?= esc($row['email']); ?>
                                            </td>
                                        */ ?>              
                                        <td><?= esc($row['tempat_latihan'] ?? '-'); ?></td>
                                        <td><?= esc($row['no_telepon']); ?></td>
                                        <td>
                                            <span class="badge bg-primary px-3"><?= esc($row['nama_cabor'] ?? '-'); ?></span>
                                        </td>
                                        <td><?= esc($row['jumlah_anggota_aktif']); ?></td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="<?= site_url('admin/club/edit/'.$row['id_club']) ?>" 
                                                   class="btn btn-sm btn-outline-info rounded-circle" 
                                                   data-bs-toggle="tooltip" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <a href="<?= site_url('admin/club/delete/'.$row['id_club']) ?>" 
                                                   onclick="return confirm('Yakin hapus data ini?')" 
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
                                            <i class="bi bi-inbox me-2"></i> Belum ada data club
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted">
                            Halaman <?= $pager->getCurrentPage('club') ?> dari <?= $pager->getPageCount('club') ?>
                        </small>

                        <?= $pager->links('club', 'club_pagination') ?>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>

<script>
    // Tooltip Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>

<?= $this->endSection() ?>
