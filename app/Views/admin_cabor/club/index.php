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

@media (max-width: 768px) { 
    .filter-row { 
        flex-direction: column; 
    } 
}
</style>
<div class="page-heading mb-4">
    <h3><i class="bi bi-people-fill text-primary"></i> Data Club</h3>
    <p class="text-muted">Manajemen data club di bawah cabang olahraga Anda</p>
</div>

<form method="get" action="<?= base_url('admin-cabor/club') ?>" class="filter-panel mb-4">
    <div class="filter-row">

        <!-- 🔍 Pencarian -->
        <div class="filter-field">
            <label for="search">Pencarian</label>
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="search" id="search" value="<?= esc($search ?? '') ?>"
                    placeholder="Cari nama club, pemilik, manajer...">
            </div>
        </div>

        <!-- 👤 Filter Manajer -->
        <div class="filter-field">
            <label for="manajer">Nama Manajer</label>
            <input type="text" name="manajer" id="manajer" value="<?= esc($filterManajer ?? '') ?>"
                class="form-control" placeholder="Masukkan nama manajer...">
        </div>

        <!-- 🎯 Tombol -->
        <div class="filter-actions">
            <button type="submit" class="btn-blue">
                <i class="bi bi-funnel me-1"></i> Terapkan
            </button>
            <a href="<?= base_url('admin-cabor/club') ?>" class="btn-outline">
                <i class="bi bi-arrow-repeat me-1"></i> Reset
            </a>
        </div>
    </div>
</form>



<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-list-task text-success me-2"></i> Daftar Club</h5>
        <a href="<?= site_url('admin-cabor/club/create') ?>" class="btn btn-primary btn-sm rounded-pill">
            <i class="bi bi-plus-circle"></i> Tambah Club
        </a>
    </div>

    <div class="card-body">
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Club</th>
                        <th>Telepon</th>
                        <th>Alamat Club</th>
                        <!--<th>Email</th>-->
                        <th>Tempat Latihan</th>
                        <th>Website</th>
                        <th>Tanggal Berdiri</th>
                        <th>Jumlah Anggota</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($club)): ?>
                        <?php 
                            $perPage     = $pager->getPerPage('club') ?? 10;
                            $currentPage = $pager->getCurrentPage('club');
                            $no = 1 + ($perPage * ($currentPage - 1));
                            foreach ($club as $row):
                        ?>                        
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="text-start fw-semibold"><?= esc($row['nama_club']) ?></td>
                            <td><?= esc($row['no_telepon']) ?></td>
                            <?php /*
                                <td>
                                    <?= esc($row['email']) ?>
                                </td>
                            */ ?>        
                            <td><?= esc($row['alamat'] ?? '-') ?></td>
                            <td><?= esc($row['tempat_latihan'] ?? '-'); ?></td>
                            <td>
                                <?php if ($row['website']) : ?>
                                    <a href="<?= esc($row['website']) ?>" target="_blank" class="text-decoration-none">
                                        <i class="bi bi-globe"></i> Kunjungi
                                    </a>
                                <?php else : ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= esc($row['tanggal_berdiri'] ?? '-') ?></td>
                            <td><?= esc($row['jumlah_anggota_aktif'] ?? '-') ?></td>
                            <td>
                                <a href="<?= site_url('admin-cabor/club/edit/' . $row['id_club']) ?>"
                                   class="btn btn-outline-info btn-sm rounded-circle" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="<?= site_url('admin-cabor/club/delete/' . $row['id_club']) ?>"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')"
                                   class="btn btn-outline-danger btn-sm rounded-circle" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach;
                    else : ?>
                        <tr>
                            <td colspan="8" class="text-muted py-4">Belum ada data club</td>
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

<?= $this->endSection() ?>
