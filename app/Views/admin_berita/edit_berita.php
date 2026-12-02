<?= $this->extend('admin_berita/layout') ?>
<?= $this->section('konten') ?>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
  .gradient-title {
    background: linear-gradient(135deg, #0056b3, #6610f2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
  }
</style>

<div class="mb-6">
  <h3 class="gradient-title text-3xl mb-2"><i class="bi bi-pencil-fill me-2"></i> Edit Berita</h3>
  <p class="text-gray-500">Perbarui informasi berita yang telah dibuat</p>
</div>

<div class="bg-white rounded-xl shadow-lg p-6">
  <form action="<?= site_url('admin-berita/update/' . $berita['id_berita']) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="mb-4">
      <label class="block font-semibold text-gray-700 mb-1">Judul Berita</label>
      <input type="text" name="judul" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring focus:ring-blue-200" value="<?= esc($berita['judul']) ?>" required>
    </div>

    <div class="mb-4">
      <label class="block font-semibold text-gray-700 mb-1">Isi Berita</label>
      <textarea name="isi_berita" rows="8" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring focus:ring-blue-200"><?= esc($berita['isi_berita']) ?></textarea>
    </div>

    <div class="mb-4">
      <label class="block font-semibold text-gray-700 mb-1">Status</label>
      <select name="status" class="border border-gray-300 rounded-lg p-2.5 w-full focus:ring focus:ring-blue-200">
        <option value="draft" <?= $berita['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
        <option value="publish" <?= $berita['status'] == 'publish' ? 'selected' : '' ?>>Publish</option>
      </select>
    </div>

    <div class="mb-4">
      <label class="block font-semibold text-gray-700 mb-1">Gambar Saat Ini</label>
      <?php if ($berita['gambar']): ?>
        <img src="<?= base_url('uploads/berita/' . $berita['gambar']) ?>" class="w-64 rounded-lg mb-2 shadow">
      <?php else: ?>
        <p class="text-gray-500">Belum ada gambar</p>
      <?php endif; ?>
      <input type="file" name="gambar" class="mt-2 border border-gray-300 p-2 rounded-lg w-full">
    </div>

    <div class="mb-4">
      <label class="block font-semibold text-gray-700 mb-1">URL Eksternal</label>
      <input type="url" name="url_eksternal" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring focus:ring-blue-200" value="<?= esc($berita['url_eksternal']) ?>">
    </div>

    <div class="mb-4">
      <label class="block font-semibold text-gray-700 mb-1">Sumber</label>
      <input type="text" name="sumber" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring focus:ring-blue-200" value="<?= esc($berita['sumber']) ?>">
    </div>


    <div class="flex justify-end gap-3">
      <a href="<?= site_url('admin-berita/daftar') ?>" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg flex items-center gap-2"><i class="bi bi-x-circle"></i> Batal</a>
      <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2"><i class="bi bi-save"></i> Simpan Perubahan</button>
    </div>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/tinymce@6.7.0/tinymce.min.js"></script>

<script>
tinymce.init({
  selector: 'textarea[name=isi_berita]',
  height: 500,
  plugins: 'image link media table code lists',
  toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist outdent indent | image media link | code',
  menubar: 'file edit view insert format tools table',
  branding: false,
  statusbar: false, 
  content_style: 'body { font-family:Inter, sans-serif; font-size:14px; line-height:1.6 }',
});
</script>


<?= $this->endSection() ?>
