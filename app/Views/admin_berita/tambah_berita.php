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
  <h3 class="gradient-title text-3xl mb-2"><i class="bi bi-plus-circle-fill me-2"></i> Tambah Berita</h3>
  <p class="text-gray-500">Masukkan berita baru untuk ditampilkan di portal Dispora Kutim</p>
</div>

<div class="bg-white rounded-xl shadow-lg p-6">
  <form action="<?= base_url('admin-berita/simpan') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <!-- Judul -->
    <div class="mb-4">
      <label class="block font-semibold text-gray-700 mb-1">Judul Berita</label>
      <input type="text" name="judul" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring focus:ring-blue-200" placeholder="Masukkan judul berita..." required>
    </div>

    <!-- Isi -->
    <div class="mb-4">
      <label class="block font-semibold text-gray-700 mb-1">Isi Berita</label>
      <textarea name="isi_berita" id="isi_berita" rows="8" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring focus:ring-blue-200"></textarea>
    </div>

    <div class="grid md:grid-cols-2 gap-6 mb-6">
      <!-- Gambar -->
      <div>
        <label class="block font-semibold text-gray-700 mb-1">Gambar Utama</label>
        <input type="file" name="gambar" class="border border-gray-300 p-2 rounded-lg w-full">
      </div>

      <!-- Status -->
      <div>
        <label class="block font-semibold text-gray-700 mb-1">Status</label>
        <select name="status" class="border border-gray-300 rounded-lg p-2.5 w-full focus:ring focus:ring-blue-200">
          <option value="draft">Draft</option>
          <option value="publish">Publish</option>
        </select>
      </div>
    </div>

    <div class="mb-4">
      <label class="block font-semibold text-gray-700 mb-1">URL Eksternal</label>
      <input type="url" name="url_eksternal" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring focus:ring-blue-200" placeholder="https://...">
    </div>

    <div class="mb-4">
      <label class="block font-semibold text-gray-700 mb-1">Sumber</label>
      <input type="text" name="sumber" class="w-full border border-gray-300 rounded-lg p-2.5 focus:ring focus:ring-blue-200" placeholder="Misal: detik.com">
    </div>


    <div class="flex justify-end gap-3">
      <a href="<?= site_url('admin-berita/daftar') ?>" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg flex items-center gap-2">
        <i class="bi bi-x-circle"></i> Batal
      </a>
      <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
        <i class="bi bi-save"></i> Simpan Berita
      </button>
    </div>
  </form>
</div>

<!-- TinyMCE -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script>
tinymce.init({
  selector: '#isi_berita',
  height: 500,
  plugins: 'image link media table code lists',
  toolbar: 'undo redo | formatselect | bold italic underline | alignleft aligncenter alignright | bullist numlist outdent indent | image media link | code',
  menubar: 'file edit view insert format tools table',
  branding: false,
  statusbar: false,
  content_style: 'body { font-family:Inter, sans-serif; font-size:14px; line-height:1.6 }',
  images_upload_url: '<?= base_url("upload") ?>',
});
</script>

<?= $this->endSection() ?>
