<?= $this->extend('admin_berita/layout') ?>
<?= $this->section('konten') ?>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
  :root {
    --primary: #0056b3;
    --secondary: #6610f2;
    --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
  }
  .title-gradient {
    font-weight: 800;
    font-size: 2.3rem;
    background: var(--gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
</style>

<div class="mb-6">
  <h3 class="title-gradient mb-2"><i class="bi bi-eye-fill me-2"></i> Detail Berita</h3>
  <p class="text-gray-500">Menampilkan detail lengkap berita yang dipilih</p>
</div>

<div class="bg-white p-6 rounded-xl shadow-md">
  <?php if (!empty($berita)): ?>
    <h4 class="text-2xl font-bold mb-3 text-gray-800"><?= esc($berita['judul']) ?></h4>
    <div class="flex items-center text-sm text-gray-500 mb-4">
      <i class="bi bi-person me-1"></i> <?= esc($berita['penulis']) ?> 
      <span class="mx-2">•</span>
      <i class="bi bi-calendar me-1"></i> <?= date('d M Y H:i', strtotime($berita['tanggal_publish'])) ?> WITA
      <span class="mx-2">•</span>
      <span class="<?= $berita['status'] == 'publish' ? 'text-green-600' : 'text-gray-600' ?>">
        <i class="bi <?= $berita['status'] == 'publish' ? 'bi-check-circle' : 'bi-file-earmark' ?>"></i> <?= ucfirst($berita['status']) ?>
      </span>
    </div>

    <?php if ($berita['url_eksternal']): ?>
      <p class="text-md text-[#FF6A3D] mb-4">
        Sumber: <a href="<?= esc($berita['url_eksternal']) ?>" target="_blank" class="text-[--primary]" style="text-decoration: underline;"> <?= esc($berita['sumber'] ?? $berita['url_eksternal']) ?></a>
      </p>
    <?php endif; ?>

    <?php if ($berita['gambar']): ?>
      <img src="<?= base_url('uploads/berita/' . $berita['gambar']) ?>" alt="Gambar Berita" class="rounded-xl w-full max-h-[450px] object-cover mb-6 shadow">
    <?php endif; ?>

    <div class="prose max-w-none text-gray-800 mb-6"><?= nl2br(esc($berita['isi_berita'])) ?></div>

    <div class="flex gap-3">
      <a href="<?= site_url('admin-berita/edit/' . $berita['id_berita']) ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2"><i class="bi bi-pencil"></i> Edit</a>

      <?php if ($berita['status'] == 'publish'): ?>
        <a href="<?= site_url('admin-berita/draft/' . $berita['id_berita']) ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center gap-2"><i class="bi bi-arrow-down-circle"></i> Ubah ke Draft</a>
      <?php else: ?>
        <a href="<?= site_url('admin-berita/publish/' . $berita['id_berita']) ?>" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center gap-2"><i class="bi bi-upload"></i> Publish</a>
      <?php endif; ?>

      <a href="<?= site_url('admin-berita/daftar') ?>" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg flex items-center gap-2"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
    
  <?php else: ?>
    <p class="text-gray-500">Data berita tidak ditemukan.</p>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
