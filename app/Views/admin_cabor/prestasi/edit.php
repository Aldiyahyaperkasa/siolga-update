<?= $this->extend('admin_cabor/layout') ?>
<?= $this->section('konten') ?>

<div class="page-heading mb-4">
	<h3><i class="bi bi-pencil-square text-warning"></i> Edit Data Prestasi</h3>
	<p class="text-muted">Perbarui informasi prestasi cabang olahraga Anda</p>
</div>

<div class="card shadow-sm border-0 rounded-4">
	<div class="card-header bg-white d-flex justify-content-between align-items-center">
		<h5 class="mb-0">
			<i class="bi bi-trophy text-success me-2"></i> Form Edit Prestasi
		</h5>
		<a href="<?= site_url('admin-cabor/prestasi') ?>" class="btn btn-outline-secondary btn-sm rounded-pill">
			<i class="bi bi-arrow-left"></i> Kembali
		</a>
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

		<form action="<?= site_url('admin-cabor/prestasi/update/' . $prestasi['id_prestasi']) ?>" method="post" enctype="multipart/form-data">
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
					><?= old('deskripsi', $prestasi['deskripsi']) ?></textarea>
				</div>
				<div class="col-md-6">
					<label for="lokasi" class="form-label fw-semibold">Lokasi Kegiatan</label>
					<input
						type="text"
						name="lokasi"
						id="lokasi"
						value="<?= old('lokasi', $prestasi['lokasi']) ?>"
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
                            <option value="<?= $level ?>" <?= $prestasi['level'] === $level ? 'selected' : '' ?>>
                                <?= $level ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

				<div class="col-md-6">
					<label for="foto" class="form-label fw-semibold">Foto Prestasi</label>
					<div class="d-flex align-items-center gap-3">
						<?php if ($prestasi['foto']): ?>
							<a href="<?= base_url('uploads/prestasi/' . $prestasi['foto']) ?>" target="_blank">
								<img
									src="<?= base_url('uploads/prestasi/' . $prestasi['foto']) ?>"
									alt="Foto Prestasi"
									width="80"
									class="rounded border"
								>
							</a>
						<?php else: ?>
							<span class="text-muted">Belum ada foto</span>
						<?php endif; ?>
						<input
							type="file"
							name="foto"
							id="foto"
							class="form-control rounded-3"
							accept="image/*"
						>
					</div>
					<small class="text-muted">Kosongkan jika tidak ingin mengubah foto. Maksimal 2MB.</small>
				</div>
			</div>

			<div class="d-flex justify-content-end mt-4">
				<button type="reset" class="btn btn-outline-secondary rounded-pill me-2">
					<i class="bi bi-x-circle"></i> Reset
				</button>
				<button type="submit" class="btn btn-warning rounded-pill text-white">
					<i class="bi bi-save"></i> Update
				</button>
			</div>
		</form>
	</div>
</div>

<?= $this->endSection() ?>
