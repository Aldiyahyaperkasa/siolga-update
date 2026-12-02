<?= $this->extend('superadmin/layout') ?>
<?= $this->section('konten') ?>

<style>
    td { color:#000 !important; }

    .filter-panel {
        background:#fff;
        border:1px solid #e0e0e0;
        border-radius:10px;
        padding:20px 24px;
        margin-bottom:25px;
        box-shadow:0 2px 8px rgba(47,58,140,0.08);
    }

    .filter-row {
        display:flex;
        flex-wrap:wrap;
        align-items:flex-end;
        gap:18px;
    }

    .filter-field {
        flex:1;
        min-width:230px;
    }

    .filter-field label {
        font-weight:600;
        color:#2F3A8C;
        margin-bottom:6px;
        font-size:.9rem;
    }

    .search-box {
        display:flex;
        align-items:center;
        border:1px solid #c5c5e0;
        border-radius:8px;
        padding:6px 10px;
        background:#fafbff;
    }

    .search-box i { color:#2F3A8C; margin-right:8px; }
    .search-box input { border:none; outline:none; flex:1; background:transparent; }

    select {
        width:100%;
        border:1px solid #c5c5e0;
        border-radius:8px;
        padding:6px 10px;
        font-size:.9rem;
        background:#fafbff;
    }

    select:focus {
        border-color:#2F3A8C;
        box-shadow:0 0 0 3px rgba(47,58,140,0.15);
    }

    .filter-actions {
        display:flex;
        gap:10px;
        align-items:center;
    }

    .btn-blue {
        background:linear-gradient(90deg, #2F3A8C 0%, #FF6B00 100%);
        border:none;
        color:#fff;
        border-radius:8px;
        padding:8px 18px;
        font-weight:600;
    }

    .btn-blue:hover { background:#2F3A8C; }

    .btn-outline {
        background:transparent;
        border:1px solid #2F3A8C;
        color:#2F3A8C;
        padding:8px 18px;
        border-radius:8px;
        font-weight:600;
        text-decoration:none;
    }

    .btn-outline:hover {
        background:#FF7F00;
        color:#fff;
        border-color:#FF7F00;
    }
</style>

<div class="page-heading mb-4">
    <h3 class="fw-bold text-dark">
        <i class="bi bi-building-fill text-primary me-2"></i> Data Sarana & Prasarana
    </h3>
    <p class="text-muted">
        Manajemen fasilitas olahraga dan prasarana oleh Superadmin Dispora Kutai Timur
    </p>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12">

            <!-- FILTER -->
            <form method="get" action="<?= base_url('superadmin/sarana-prasarana') ?>" class="filter-panel">
                <div class="filter-row">

                    <div class="filter-field">
                        <label for="search">Pencarian</label>
                        <div class="search-box">
                            <i class="bi bi-search"></i>
                            <input type="text"
                                   name="search"
                                   placeholder="Cari nama fasilitas..."
                                   value="<?= esc($search) ?>">
                        </div>
                    </div>

                    <div class="filter-field">
                        <label>Tipe Fasilitas</label>
                        <select name="tipe">
                            <option value="">-- Semua Tipe --</option>
                            <?php foreach ($listTipe as $tp): ?>
                                <option value="<?= $tp['tipe_fasilitas'] ?>"
                                    <?= $filterTipe == $tp['tipe_fasilitas'] ? 'selected' : '' ?>>
                                    <?= esc($tp['tipe_fasilitas']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="filter-field">
                        <label>Lokasi</label>
                        <select name="lokasi">
                            <option value="">-- Semua Lokasi --</option>
                            <?php foreach ($listLokasi as $lk): ?>
                                <option value="<?= $lk['lokasi'] ?>"
                                    <?= $filterLokasi == $lk['lokasi'] ? 'selected' : '' ?>>
                                    <?= esc($lk['lokasi']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button class="btn-blue" type="submit">
                            <i class="bi bi-funnel me-1"></i> Terapkan
                        </button>
                        <a href="<?= site_url('superadmin/sarana-prasarana') ?>" class="btn-outline">
                            <i class="bi bi-arrow-repeat me-1"></i> Reset
                        </a>
                    </div>

                </div>
            </form>

            <!-- TABEL -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-semibold mb-0">
                        <i class="bi bi-list-task text-primary me-2"></i> Daftar Sarana & Prasarana
                    </h5>
                </div>

                <div class="card-body mt-3">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th class="text-start">Nama</th>
                                    <th>Tipe</th>
                                    <th>Lokasi</th>
                                    <th>Kepemilikan</th>
                                    <th>Gambar</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if ($sarana): ?>
                                    
                                    <?php
                                        $perPage     = $pager->getPerPage('sarana_prasarana');
                                        $currentPage = $pager->getCurrentPage('sarana_prasarana');
                                        $no          = 1 + ($perPage * ($currentPage - 1));
                                    ?>

                                    <?php foreach ($sarana as $row): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td class="text-start fw-medium">
                                            <?= esc($row['nama_fasilitas']); ?>
                                        </td>

                                        <td>
                                            <span class="badge bg-primary px-3">
                                                <?= esc($row['tipe_fasilitas']); ?>
                                            </span>
                                        </td>

                                        <td><?= esc($row['lokasi']); ?></td>
                                        <td><?= esc($row['kepemilikan']); ?></td>

                                        <td>
                                            <?php if ($row['gambar']): ?>
                                                <a href="<?= base_url('uploads/sarana/' . $row['gambar']) ?>"
                                                   target="_blank"
                                                   class="btn btn-sm btn-outline-success rounded-pill">
                                                    <i class="bi bi-file-earmark-image me-1"></i> Lihat
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>

                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="py-4 text-muted">
                                            <i class="bi bi-inbox me-2"></i>
                                            Tidak ada data ditemukan
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                        </table>
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <small class="text-muted">
                            Halaman <?= $pager->getCurrentPage('sarana_prasarana') ?>
                            dari <?= $pager->getPageCount('sarana_prasarana') ?>
                        </small>

                        <?= $pager->links('sarana_prasarana', 'sarana_prasarana_pagination') ?>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<?= $this->endSection() ?>
