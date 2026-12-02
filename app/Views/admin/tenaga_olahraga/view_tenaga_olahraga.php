<?= $this->extend('admin/layout') ?>
<?= $this->section('konten') ?>

<div class="page-heading mb-4">
    <h3 class="fw-bold text-dark">
        <i class="bi bi-people-fill text-success me-2"></i> Tenaga Olahraga
    </h3>
    <p class="text-muted">Manajemen data tenaga olahraga yang terdaftar dalam sistem</p>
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

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-list-task text-success me-2"></i> Daftar Tenaga Olahraga
                    </h5>
                    <a href="<?= site_url('admin/tenaga-olahraga/create') ?>" class="btn btn-sm btn-primary rounded-pill shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Tenaga Olahraga
                    </a>
                </div>

                <div class="card-body mt-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%;">#</th>
                                    <th class="text-start">Nama Lengkap</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Organisasi</th>
                                    <th>Posisi</th>
                                    <th>Spesialisasi</th>
                                    <th style="width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($tenaga)): ?>
                                    <?php $no=1; foreach($tenaga as $row): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td class="text-start fw-medium"><?= esc($row['nama_lengkap']); ?></td>
                                        <td><?= esc($row['jenis_kelamin']); ?></td>
                                        <td><?= esc($row['nama_organisasi']); ?></td>
                                        <td>
                                            <span class="badge rounded-pill bg-gradient bg-info px-3">
                                                <?= esc($row['posisi']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill bg-gradient bg-success px-3">
                                                <?= esc($row['spesialisasi']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="<?= site_url('admin/tenaga-olahraga/edit/'.$row['id_tenaga']) ?>" 
                                                   class="btn btn-sm btn-outline-info rounded-circle" 
                                                   data-bs-toggle="tooltip" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <a href="<?= site_url('admin/tenaga-olahraga/delete/'.$row['id_tenaga']) ?>" 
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
                                            <i class="bi bi-inbox me-2"></i> Belum ada data tenaga olahraga
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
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

<?= $this->endSection() ?>
