<?= $this->extend('admin_berita/layout') ?>
<?= $this->section('konten') ?>

<!-- <script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"> -->


<style>
      :root {
    --primary: #0056b3;
    --secondary: #6610f2;
    --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
    --text-dark: #222;
    --text-muted: #6c757d;
    --bg-light: #f8f9fb;
    --card-bg: #fff;
    }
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
    width: 100%; 
    border: 1px solid #c5c5e0;
    border-radius: 8px; 
    padding: 6px 10px;
    font-size: 0.9rem; 
    background-color: #fafbff;
}
select:focus { 
    border-color: #2F3A8C; 
    box-shadow: 0 0 0 3px rgba(47,58,140,0.15); 
    outline: none; 
}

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
    font-weight: 600; 
    cursor: pointer;
}
.btn-blue:hover { 
    background: #2F3A8C; 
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

.badge-status {
    padding: 6px 12px;
    font-size: 0.8rem;
    border-radius: 20px;
}
.bg-draft {
    background: #ffe8a1;
    color: #735c00;
}
.bg-publish {
    background: #c9ffd1;
    color: #007f1c;
}

@media (max-width: 768px) { 
    .filter-row { 
        flex-direction: column; 
    } 
}
</style>

<div class="page-heading mb-4">
    <h3 class="fw-bold text-dark">
        <i class="bi bi-newspaper text-primary me-2"></i> Daftar Berita
    </h3>
    <p class="text-muted">Manajemen seluruh berita yang diterbitkan maupun masih draft</p>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12">

            <!-- Flash Message -->
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= session()->getFlashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-x-circle-fill me-2"></i>
                    <?= session()->getFlashdata('error'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- FILTER PANEL -->
            <form method="get" action="<?= base_url('admin-berita/daftar') ?>" class="filter-panel">
                <div class="filter-row">

                    <!-- Search -->
                    <div class="filter-field">
                        <label for="search">Pencarian</label>
                        <div class="search-box">
                            <i class="bi bi-search"></i>
                            <input type="text" name="search" id="search" value="<?= esc($search ?? '') ?>"
                                   placeholder="Cari judul atau penulis...">
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="filter-field">
                        <label for="status">Status Berita</label>
                        <select name="status" class="form-select">
                            <option value="">-- Semua Status --</option>
                            <option value="publish" <?= ($status ?? '') == 'publish' ? 'selected' : '' ?>>Publish</option>
                            <option value="draft" <?= ($status ?? '') == 'draft' ? 'selected' : '' ?>>Draft</option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn-blue"><i class="bi bi-funnel me-1"></i> Terapkan</button>
                        <a href="<?= site_url('admin-berita/daftar') ?>" class="btn-outline">
                            <i class="bi bi-arrow-repeat me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>

            <!-- CARD -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-files text-primary me-2"></i> Daftar Berita
                    </h5>
                    <a href="<?= site_url('admin-berita/tambah') ?>" class="btn btn-sm btn-primary rounded-pill shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Berita
                    </a>
                </div>

                <div class="card-body mt-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:5%;">#</th>
                                    <th class="text-start">Judul</th>
                                    <th>Penulis</th>
                                    <th>Tanggal Publish</th>
                                    <th>Sumber</th>
                                    <th>Status</th>
                                    <th style="width:15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($berita)): ?>
                                    <?php 
                                        $perPage     = $pager->getPerPage('berita') ?? 10;
                                        $currentPage = $pager->getCurrentPage('berita');
                                        $no = 1 + ($perPage * ($currentPage - 1));
                                        foreach ($berita as $b):
                                    ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <!-- Judul -->
                                        <td class="text-start fw-medium"><?= esc($b['judul']) ?></td>

                                        <!-- Penulis -->
                                        <td><?= esc($b['penulis']) ?></td>

                                        <!-- Tanggal -->
                                        <td><?= date('d M Y', strtotime($b['tanggal_publish'])) ?></td>

                                        <!-- SUMBER -->
                                        <td class="text-center">
                                            <?php if (!empty($b['url_eksternal'])): ?>
                                                <a href="<?= esc($b['url_eksternal']) ?>" 
                                                  target="_blank" 
                                                  class="btn btn-sm btn-warning rounded-pill px-3 shadow-sm"
                                                  title="Lihat sumber berita">
                                                    <i class="bi bi-box-arrow-up-right"></i> Sumber
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- STATUS -->
                                        <td>
                                            <?php if ($b['status'] == 'publish'): ?>
                                                <span class="badge-status bg-publish">Publish</span>
                                            <?php else: ?>
                                                <span class="badge-status bg-draft">Draft</span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- AKSI -->
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">

                                                <!-- DETAIL -->
                                                <a href="<?= site_url('admin-berita/detail/'.$b['id_berita']) ?>"
                                                  class="btn btn-sm btn-outline-primary rounded-circle"
                                                  data-bs-toggle="tooltip" title="Lihat Detail">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                <!-- EDIT -->
                                                <a href="<?= site_url('admin-berita/edit/'.$b['id_berita']) ?>"
                                                  class="btn btn-sm btn-outline-info rounded-circle"
                                                  data-bs-toggle="tooltip" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <!-- DELETE -->
                                                <a href="<?= site_url('admin-berita/hapus/'.$b['id_berita']) ?>"
                                                  onclick="return confirm('Hapus berita ini?')"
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
                                            <i class="bi bi-inbox me-2"></i> Belum ada berita
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <small class="text-muted">
                            Halaman <?= $pager->getCurrentPage('berita') ?> dari <?= $pager->getPageCount('berita') ?>
                        </small>
                        <?= $pager->links('berita', 'berita_pagination') ?>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<script>
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
tooltipTriggerList.map(function (el) {
    return new bootstrap.Tooltip(el)
})
</script>

<?= $this->endSection() ?>
