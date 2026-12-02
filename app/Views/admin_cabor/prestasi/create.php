<?= $this->extend('admin_cabor/layout') ?>
<?= $this->section('konten') ?>

<div class="page-heading mb-4">
	<h3><i class="bi bi-plus-circle-fill text-primary"></i> Tambah Data Prestasi</h3>
	<p class="text-muted">Formulir untuk menambahkan data prestasi cabang olahraga Anda</p>
</div>

<div class="card shadow-sm border-0 rounded-4">
	<div class="card-header bg-white d-flex justify-content-between align-items-center">
		<h5 class="mb-0">
			<i class="bi bi-clipboard-plus text-success me-2"></i> Form Tambah Prestasi
		</h5>
	</div>

	<div class="card-body">
		<?php if (session()->getFlashdata('errors')): ?>
			<div class="alert alert-danger">
				<ul class="mb-0">
					<?php foreach (session()->getFlashdata('errors') as $error): ?>
						<li><?= esc($error) ?></li>
					<?php endforeach ?>
				</ul>
			</div>
		<?php endif; ?>

		<form action="<?= site_url('admin-cabor/prestasi/store') ?>" method="post" enctype="multipart/form-data">
			<?= csrf_field() ?>

			<div class="row mb-3">
				<div class="col-md-6">
					<label for="deskripsi" class="form-label fw-semibold">Deskripsi Prestasi</label>
					<textarea
						name="deskripsi"
						id="deskripsi"
						class="form-control rounded-3"
						rows="3"
						placeholder="Contoh: Juara 1 Kejuaraan Provinsi Kalimantan Timur"
					><?= old('deskripsi') ?></textarea>
				</div>
				<div class="col-md-6">
					<label for="lokasi" class="form-label fw-semibold">Lokasi Kegiatan</label>
					<input
						type="text"
						name="lokasi"
						id="lokasi"
						value="<?= old('lokasi') ?>"
						class="form-control rounded-3"
						placeholder="Masukkan lokasi kegiatan"
					>
				</div>
			</div>

			<div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Level Prestasi</label>
                    <select name="level" class="form-select" required>
                        <option value="">-- Pilih Level --</option>
                        <?php foreach ($levelList as $level): ?>
                            <option value="<?= $level ?>"><?= $level ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
				<div class="col-md-6">
					<label for="foto" class="form-label fw-semibold">Upload Foto</label>
					<input
						type="file"
						name="foto"
						id="foto"
						class="form-control rounded-3"
						accept="image/*"
					>
					<small class="text-muted">Format: JPG, PNG, JPEG — Maksimal 2MB</small>
				</div>
			</div>

			<div class="d-flex justify-content-between mt-4">
				<div class="col-md-6">
					<a href="<?= site_url('admin-cabor/prestasi') ?>" class="btn btn-outline-secondary rounded-pill me-2">
						<i class="bi bi-arrow-left"></i> Kembali
					</a>
				</div>
				<div class="col-md-6 text-end">
					<button type="reset" class="btn btn-outline-secondary rounded-pill me-2">
						<i class="bi bi-x-circle"></i> Reset
					</button>
					<button type="submit" class="btn btn-primary rounded-pill">
						<i class="bi bi-save"></i> Simpan
					</button>
				</div>
			</div>
		</form>
	</div>
</div>

<?= $this->endSection() ?>
