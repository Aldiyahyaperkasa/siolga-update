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

.search-box,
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
}

@media (max-width: 768px) { 
    .filter-row { 
        flex-direction: column; 
    } 
}
</style>

<div class="page-heading mb-4">
    <h3><i class="bi bi-trophy-fill text-warning"></i> Data Prestasi</h3>
    <p class="text-muted">Manajemen data prestasi kegiatan olahraga</p>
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
            <?php endif; ?>    

            <form method="get" action="<?= base_url('admin/prestasi') ?>" class="filter-panel mb-4">
                <div class="filter-row">

                    <!-- Search -->
                    <div class="filter-field">
                        <label for="search">Pencarian</label>
                        <div class="search-box">
                            <i class="bi bi-search"></i>
                            <input type="text" name="search" value="<?= esc($search ?? '') ?>" placeholder="Cari prestasi...">
                        </div>
                    </div>

                    <!-- Filter Cabor -->
                    <div class="filter-field">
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
                    </div>


                    <div class="filter-actions">
                        <button type="submit" class="btn-blue"><i class="bi bi-funnel"></i> Terapkan</button>
                        <a href="<?= base_url('admin/prestasi') ?>" class="btn-outline"><i class="bi bi-arrow-repeat"></i> Reset</a>
                    </div>

                </div>
            </form>


            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-list-task text-success me-2"></i> Daftar Prestasi</h5>
                    <a href="<?= site_url('admin/prestasi/create') ?>" class="btn btn-primary btn-sm rounded-pill">
                        <i class="bi bi-plus-circle"></i> Tambah Prestasi
                    </a>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Deskripsi</th>
                                    <th>Lokasi</th>
                                    <th>Level</th>
                                    <th>Cabang Olahraga</th>
                                    <th>Foto</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($prestasi)):?>
                                <?php
                                    $perPage     = $pager->getPerPage('prestasi') ?? 10;
                                    $currentPage = $pager->getCurrentPage('prestasi');
                                    $no = 1 + ($perPage * ($currentPage - 1));

                                    foreach ($prestasi as $row):
                                ?>       
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="text-start"><?= esc($row['deskripsi']) ?></td>
                                    <td><?= esc($row['lokasi']) ?></td>
                                    <td><span class="badge bg-primary"><?= esc($row['level']) ?></span></td>
                                    <td><?= esc($row['nama_cabor'] ?? '-') ?></td>
                                    <td>
                                        <?php if(!empty($row['foto'])): ?>
                                            <a href="<?= base_url('uploads/prestasi/'.$row['foto']) ?>" 
                                            target="_blank" 
                                            class="btn btn-sm btn-outline-success rounded-pill">
                                                <i class="bi bi-file-earmark-text me-1"></i> Lihat
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?= site_url('admin/prestasi/edit/'.$row['id_prestasi']) ?>" class="btn btn-outline-info btn-sm rounded-circle">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="<?= site_url('admin/prestasi/delete/'.$row['id_prestasi']) ?>" 
                                        onclick="return confirm('Yakin ingin menghapus data ini?')" 
                                        class="btn btn-outline-danger btn-sm rounded-circle">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; else: ?>
                                    <tr><td colspan="7" class="text-muted py-4">Belum ada data prestasi</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted">
                            Halaman <?= $pager->getCurrentPage('prestasi') ?> dari <?= $pager->getPageCount('prestasi') ?>
                        </small>
                        <?= $pager->links('prestasi', 'prestasi_pagination') ?>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    new TomSelect('#caborSelect', {
        placeholder: 'Semua Cabang Olahraga',
        allowEmptyOption: true,
        create: false,
        searchField: ['text'],
        maxOptions: 100,
        render: {
            no_results: function () {
                return '<div class="px-3 py-2 text-muted">Tidak ditemukan</div>';
            }
        }
    });
});
</script>

<?= $this->endSection() ?>