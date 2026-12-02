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
        <i class="bi bi-person-badge-fill text-primary me-2"></i> Data Pelatih
    </h3>
    <p class="text-muted">Manajemen data pelatih untuk setiap cabang olahraga yang terdaftar</p>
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
                    <i class="bi bi-x-circle-fill me-2"></i>
                    <?= session()->getFlashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="get" action="<?= base_url('admin-cabor/tenaga-olahraga/pelatih') ?>" class="filter-panel mb-4">
                <div class="filter-row">

                    <!-- Pencarian -->
                    <div class="filter-field">
                        <label for="search">Pencarian</label>
                        <div class="search-box">
                            <i class="bi bi-search"></i>
                            <input type="text" name="search" id="search" value="<?= esc($search ?? '') ?>" placeholder="Cari nama pelatih...">
                        </div>
                    </div>

                    <!-- Filter Cabor -->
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

                    <!-- Tombol -->
                    <div class="filter-actions">
                        <button type="submit" class="btn-blue"><i class="bi bi-funnel me-1"></i> Terapkan</button>
                        <a href="<?= site_url('admin-cabor/tenaga-olahraga/pelatih') ?>" class="btn-outline">
                            <i class="bi bi-arrow-repeat me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>            

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-list-task text-primary me-2"></i> Daftar Pelatih
                    </h5>
                    <a href="<?= site_url('admin-cabor/tenaga-olahraga/pelatih/create') ?>" 
                       class="btn btn-sm btn-primary rounded-pill shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Pelatih
                    </a>
                </div>

                <div class="card-body mt-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center table-pelatih">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th class="text-start">Nama Lengkap</th>
                                    <th>Umur</th>
                                    <th>Gender</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Posisi</th>
                                    <th>Cabor</th>
                                    <th>Level</th>
                                    <th>Sertifikat</th>
                                    <th style="width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($pelatih)): ?>
                                    <?php 
                                        $perPage     = $pager->getPerPage('pelatih') ?? 10;
                                        $currentPage = $pager->getCurrentPage('pelatih');
                                        $no = 1 + ($perPage * ($currentPage - 1));
                                        foreach ($pelatih as $row):
                                    ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td class="text-start fw-medium"><?= esc($row['nama_lengkap']); ?></td>
                                            <td><?= esc($row['umur']); ?></td>
                                            <td><?= esc($row['gender']); ?></td>
                                            <td><?= date('d M Y', strtotime($row['tanggal_lahir'])); ?></td>
                                            <td><?= esc($row['posisi']); ?></td>
                                            <td><?= esc($row['nama_cabor']); ?></td>
                                            <td>
                                                <span class="badge rounded-pill bg-gradient bg-primary px-3">
                                                    <?= esc($row['level']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if(!empty($row['sertifikat'])): ?>
                                                    <a href="<?= base_url('uploads/sertifikat/'.$row['sertifikat']) ?>" 
                                                       target="_blank" 
                                                       class="btn btn-sm btn-outline-success rounded-pill">
                                                        <i class="bi bi-file-earmark-text me-1"></i> Lihat
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="<?= site_url('admin-cabor/tenaga-olahraga/pelatih/edit/'.$row['id_tenaga']) ?>" 
                                                       class="btn btn-sm btn-outline-info rounded-circle" 
                                                       data-bs-toggle="tooltip" title="Edit">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <a href="<?= site_url('admin-cabor/tenaga-olahraga/pelatih/delete/'.$row['id_tenaga']) ?>" 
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
                                        <td colspan="10" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox me-2"></i> Belum ada data pelatih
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
                        <?= $pager->links('pelatih', 'pelatih_pagination') ?>
                    </div>                    
                </div>
            </div>

        </div>
    </section>
</div>

<script>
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
