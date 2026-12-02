<?= $this->extend('admin_cabor/layout') ?>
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

/* === TOM SELECT - SERAGAM SEARCH === */
.select-box .ts-wrapper {
    width: 100%;
}

.select-box .ts-control {
    display: flex;
    align-items: center;
    border: none !important;
    background: transparent !important;
    padding: 0 !important;
    min-height: unset !important;
    box-shadow: none !important;
}

.select-box .ts-control input {
    font-size: 0.9rem;
    background: transparent;
    padding: 0;
}

.select-box .ts-control .item {
    font-size: 0.9rem;
}

/* dropdown */
.ts-dropdown {
    border-radius: 10px;
    border: 1px solid #c5c5e0;
    box-shadow: 0 10px 22px rgba(47,58,140,.18);
}

.ts-dropdown .option {
    padding: 8px 12px;
    font-size: 0.9rem;
}

.ts-dropdown .option.active {
    background: #2F3A8C;
    color: #fff;
}

.ts-dropdown .option.selected {
    background: #FF7F00;
    color: #fff;
}

/* .search-box,
.search-box select,
.search-box .ts-control {
    height: 38px;
}

.select-box .ts-wrapper {
    width: 100%;
}

.select-box .ts-control {
    display: flex;
    align-items: center;
    gap: 6px;
    border: none !important;
    background: transparent !important;
    padding: 0 !important;
    box-shadow: none !important;
    min-height: 0 !important;
}

.select-box .ts-control input {
    font-size: 0.9rem;
    line-height: 1.2;
    padding: 0;
}

.select-box .ts-control .item {
    font-size: 0.9rem;
}

.ts-dropdown {
    border-radius: 10px;
    border: 1px solid #c5c5e0;
    box-shadow: 0 8px 18px rgba(47,58,140,0.15);
}

.ts-dropdown .option {
    padding: 8px 12px;
    font-size: 0.9rem;
}

.ts-dropdown .option.active {
    background: #2F3A8C;
    color: #fff;
}
.ts-dropdown .option.selected {
  background: #FF6B00;
  color: #fff;
} */

@media (max-width: 768px) { 
    .filter-row { 
        flex-direction: column; 
    } 
}
</style>


<div class="page-heading mb-4">
    <h3 class="fw-bold text-dark">
        <i class="bi bi-people-fill text-primary me-2"></i> Data Atlet
    </h3>
    <p class="text-muted">Manajemen data atlet berdasarkan cabang olahraga Anda</p>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12">
            
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= session()->getFlashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php elseif(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= session()->getFlashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="get" action="<?= base_url('admin-cabor/atlet') ?>" class="filter-panel mb-4">
                <div class="filter-row">
                    <!-- Pencarian -->
                    <div class="filter-field">
                        <label for="search">Pencarian</label>
                        <div class="search-box">
                            <i class="bi bi-search"></i>
                            <input type="text" name="search" id="search" value="<?= esc($search) ?>" placeholder="Cari nama atau nomor tanding...">
                        </div>
                    </div>

                    <!-- Filter Cabang Olahraga -->
                    <!-- <div class="filter-field">
                        <label>Cabang Olahraga</label>
                        <div class="search-box select-box">
                            <i class="bi bi-list-ul"></i>
                            <select name="cabor" id="caborSelect">
                                <option value="">Semua Cabang Olahraga</option>
                                <?php foreach ($caborList as $cb): ?>
                                    <option value="<?= $cb['id_cabor'] ?>"
                                        <?= ($caborFilter ?? '') == $cb['id_cabor'] ? 'selected' : '' ?>>
                                        <?= esc($cb['kode_cabor']) ?> - <?= esc($cb['nama_cabor']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div> -->

                    <!-- Filter Jenjang -->
                    <div class="filter-field">
                        <label for="jenjang">Jenjang</label>
                        <select id="jenjang" name="jenjang" class="form-select">
                            <option value="">-- Semua Jenjang --</option>
                            <option value="SD" <?= ($selectedJenjang == 'SD') ? 'selected' : '' ?>>SD</option>
                            <option value="SMP" <?= ($selectedJenjang == 'SMP') ? 'selected' : '' ?>>SMP</option>
                            <option value="SMA" <?= ($selectedJenjang == 'SMA') ? 'selected' : '' ?>>SMA</option>
                            <option value="D3" <?= ($selectedJenjang == 'D3') ? 'selected' : '' ?>>D3</option>
                            <option value="S1" <?= ($selectedJenjang == 'S1') ? 'selected' : '' ?>>S1</option>
                            <option value="S2" <?= ($selectedJenjang == 'S2') ? 'selected' : '' ?>>S2</option>
                            <option value="S3" <?= ($selectedJenjang == 'S3') ? 'selected' : '' ?>>S3</option>
                        </select>
                    </div>

                    <!-- Tombol -->
                    <div class="filter-actions">
                        <button type="submit" class="btn-blue"><i class="bi bi-funnel me-1"></i> Terapkan</button>
                        <a href="<?= site_url('admin-cabor/atlet') ?>" class="btn-outline"><i class="bi bi-arrow-repeat me-1"></i> Reset</a>
                    </div>
                </div>
            </form>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-list-task text-success me-2"></i> Daftar Atlet
                    </h5>
                    <a href="<?= site_url('admin-cabor/atlet/create') ?>" class="btn btn-sm btn-primary rounded-pill shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Atlet
                    </a>
                </div>

                <div class="card-body mt-4">
                    <div class="table-responsive">
                        <table class="table table-hover table-sm align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th class="text-start">Nama Lengkap</th>
                                    <th>Gender</th>
                                    <th>Tgl Lahir</th>
                                    <th>Umur</th>
                                    <th>Jenjang</th>
                                    <th>Level</th>
                                    <th style="width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($atlet)): ?>
                                <?php 
                                    $perPage     = $pager->getPerPage('atlet') ?? 10;
                                    $currentPage = $pager->getCurrentPage('atlet');
                                    $no = 1 + ($perPage * ($currentPage - 1));
                                    foreach ($atlet as $row):
                                ?>
                    
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td class="text-start fw-medium"><?= esc($row['nama_lengkap']); ?></td>
                                        <td><?= esc($row['gender']); ?></td>
                                        <td><?= date('d M Y', strtotime($row['tanggal_lahir'])); ?></td>
                                        <td><?= esc($row['umur'] ?? '-'); ?> th</td>
                                        <td>
                                            <span class="badge rounded-pill bg-primary px-3">
                                                <?= esc($row['jenjang'] ?? '-'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill bg-success px-3">
                                                <?= esc($row['level'] ?? '-'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="<?= site_url('admin-cabor/atlet/edit/'.$row['id_atlet']) ?>" 
                                                   class="btn btn-sm btn-outline-info rounded-circle" 
                                                   data-bs-toggle="tooltip" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <a href="<?= site_url('admin-cabor/atlet/delete/'.$row['id_atlet']) ?>" 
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
                                        <td colspan="8" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox me-2"></i> Belum ada data atlet
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted">
                            Halaman <?= $pager->getCurrentPage('atlet') ?> dari <?= $pager->getPageCount('atlet') ?>
                        </small>
                        <?= $pager->links('atlet', 'atlet_pagination') ?>
                    </div>
                    
                </div>
            </div>

        </div>
    </section>
</div>

<script>
    // Tooltip Bootstrap untuk icon aksi
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>

<!-- <script>
document.addEventListener('DOMContentLoaded', function () {
    new TomSelect('#caborSelect', {
        placeholder: 'Semua Cabang Olahraga',
        allowEmptyOption: true,
        create: false,
        searchField: ['text'],
        maxOptions: 100,
        render: {
            no_results: function () {
                return '<div class="px-3 py-2 text-muted">Cabang olahraga tidak ditemukan</div>';
            }
        }
    });
});
</script> -->

<?= $this->endSection() ?>