<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pencarian Data — SI Olga Kutim</title>
  <link rel="shortcut icon" href="<?= base_url() ?>image/dispora-color.png" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            kutimBlue: '#2F3A8C',
            kutimOrange: '#FF6A3D',
            kutimPeach: '#FFA94D',
            kutimLeaf: '#39B54A',
            kutimWh: '#ffff'
          },
          fontFamily: {
            display: ['Poppins', 'ui-sans-serif'],
            body: ['Inter', 'ui-sans-serif']
          },
          boxShadow: {
            glow: '0 10px 30px rgba(47,58,140,0.25)',
            soft: '0 4px 14px rgba(0,0,0,0.08)'
          }
        }
      }
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">

  <style>

    #navbar {
      transition: background-color 0.4s, box-shadow 0.4s;
    }
    #navbar-active {
      background: rgba(47,58,140,0.95);
      backdrop-filter: blur(10px);
      transition: all 0.3s ease;
    }
    #navbar.scrolled {
      background-color: #FF6A3D !important; /* Peach transparan */
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }

    .gradient-btn {
      background: linear-gradient(90deg, #FF6A3D 0%, #FFA94D 100%);
    }
    .gradient-text {
      background: linear-gradient(90deg, #FF6A3D, #FFA94D);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .modal {
      background-color: rgba(0, 0, 0, 0.8);
    }

    .gradient-bg {
      background: linear-gradient(135deg, #FF6A3D 0%, #FFA94D 100%);
    }
    .gradient-text {
      background: linear-gradient(90deg, #FF6A3D 0%, #FFA94D 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .input-focus:focus {
      border-color: #FFA94D;
      box-shadow: 0 0 0 3px rgba(255,169,77,0.25);
    }
    @media (max-width: 767px) {
      nav.md\:flex {
        display: none !important;
      }
      header#navbar {
        background: transparent !important;
        box-shadow: none !important;
      }
    }    
  </style>
</head>

<body class="font-body text-slate-800 bg-[#FFF8F1]">

  <!-- Navbar -->
<header id="siolga-navbar" class="fixed top-0 left-0 w-full z-50">
  <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
    <!-- LOGO (selalu tampil) -->
    <a href="<?= base_url('/') ?>" class="flex items-center gap-3 z-50">
      <img src="<?= base_url('image/dispora-color.png') ?>" class="h-10" alt="logo">
      <div class="leading-tight">
        <h1 class="text-white font-semibold text-lg">SI-OLGA Kutim</h1>
        <p class="text-xs text-white/80">Dispora Kutai Timur</p>
      </div>
    </a>

    <!-- Desktop nav (hidden on mobile) -->
    <nav id="desktop-nav" class="hidden md:flex items-center gap-6 z-50">
      <a href="<?= base_url('/') ?>" class="text-white text-kutimBlue">Home</a>
      <a href="<?= base_url('pencarian-data') ?>" class="text-white hover:text-kutimBlue">Pencarian Data</a>

      <!-- LOGIN BUTTON - ONLY SHOW ON MD+ -->
      <!-- <a id="login-btn-desktop" href="<?= base_url('admin/dashboard') ?>"
         class="ml-2 px-4 py-2 rounded-xl font-semibold text-white bg-gradient-to-r from-[#FF6A3D] to-[#FFA94D] hover:opacity-90">
         Masuk
      </a> -->
    </nav>

    <!-- HAMBURGER (mobile only) -->
    <button id="burger-btn" aria-expanded="false" aria-controls="mobile-menu-alt"
            class="block md:hidden text-white text-3xl z-50 focus:outline-none">
      <i class="bi bi-list"></i>
    </button>
  </div>

  <!-- MOBILE MENU (starts hidden, slides down) -->
  <div id="mobile-menu-alt"
       class="fixed left-0 right-0 top-0 transform -translate-y-full transition-transform duration-300 ease-in-out z-40"
       aria-hidden="true">
    <!-- semi-transparent backdrop -->
    <div id="mobile-backdrop" class="w-full h-screen bg-[#2F3A8C]/95 backdrop-blur-md flex flex-col items-center pt-24 space-y-4">
      <a href="<?= base_url('/') ?>" class="text-white text-kutimWh">Home</a>
      <a href="<?= base_url('pencarian-data') ?>" class="text-white hover:text-kutimWh">Pencarian Data</a>
      <!-- Masuk ada di mobile menu (optional) -->
      <!-- <a href="<?= base_url('admin/dashboard') ?>" class="w-11/12 text-center py-3 rounded-lg font-semibold bg-gradient-to-r from-[#2F3A8C] to-[#2F3A8C] text-white">
        Masuk
      </a> -->
      <!-- small close hint -->
      <button id="mobile-close-hint" class="mt-2 text-white/70 text-xs">Ketuk ikon X untuk menutup</button>
    </div>
  </div>
</header>

<style>
  #siolga-navbar { 
    background: transparent; 
  }
  #siolga-navbar a:hover { 
    background: transparent; 
    color: #2F3A8C;
  }
  #siolga-navbar.siolga-on-scroll a {
    color: #fff;
  }
  #siolga-navbar.siolga-on-scroll a:hover {
    color: #2F3A8C;
  }
  #siolga-navbar .max-w-7xl { position: relative; z-index: 60; }

  #mobile-menu-alt[aria-hidden="true"] { transform: translateY(-100%); }
  #mobile-menu-alt[aria-hidden="false"] { transform: translateY(0%); }

  #siolga-navbar.siolga-on-scroll { background-color: rgba(255,106,61,0.95); box-shadow: 0 6px 18px rgba(0,0,0,0.12); transition: background-color .25s ease; }

  #desktop-nav a { color: #ffffff; text-decoration: none; }

  @media (max-width: 767px) {
    #desktop-nav { display: none !important; }
  }
</style>

<!-- ===================== SCRIPT (toggle + scroll + close on link click) ===================== -->
<script>
  (function () {
    const header = document.getElementById('siolga-navbar');
    const burger = document.getElementById('burger-btn');
    const mobileMenu = document.getElementById('mobile-menu-alt');
    const mobileBackdrop = document.getElementById('mobile-backdrop');

    window.addEventListener('scroll', () => {
      if (window.scrollY > 60) {
        header.classList.add('siolga-on-scroll');
      } else {
        header.classList.remove('siolga-on-scroll');
      }
    });

    // TOGGLE mobile menu
    function openMenu() {
      mobileMenu.setAttribute('aria-hidden', 'false');
      burger.setAttribute('aria-expanded', 'true');
      burger.innerHTML = '<i class="bi bi-x-lg"></i>';
      document.documentElement.style.overflow = 'hidden';
    }
    function closeMenu() {
      mobileMenu.setAttribute('aria-hidden', 'true');
      burger.setAttribute('aria-expanded', 'false');
      burger.innerHTML = '<i class="bi bi-list"></i>';
      document.documentElement.style.overflow = '';
    }

    burger.addEventListener('click', () => {
      const isHidden = mobileMenu.getAttribute('aria-hidden') === 'true';
      if (isHidden) openMenu(); else closeMenu();
    });

    mobileBackdrop.addEventListener('click', (e) => {
      if (e.target === mobileBackdrop) closeMenu();
    });

    // close when any link inside mobile menu clicked
    const mobileLinks = mobileBackdrop.querySelectorAll('a');
    mobileLinks.forEach(a => a.addEventListener('click', () => closeMenu()));

    // Accessibility: close on Escape
    window.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeMenu();
    });

    // ensure initial state: hide mobile menu
    mobileMenu.setAttribute('aria-hidden', 'true');
  })();
</script>

  <!-- Hero Section -->
  <section class="relative h-[60vh] bg-cover bg-center flex items-center justify-center" style="background-image: url('<?= base_url("image/BANNER SI OLGA.jpg") ?>');">
    <div class="absolute inset-0 bg-black/30"></div>
    <div class="relative text-center text-white px-6">
      <!-- <h1 class="font-display text-4xl md:text-5xl font-extrabold mb-4">Pencarian Data Atlet & Tenaga Olahraga</h1>
      <p class="text-lg md:text-xl max-w-2xl mx-auto text-white/90">
        Temukan data atlet, pelatih, atau tenaga olahraga Kutai Timur yang telah terdaftar di SI-OLGA.
      </p> -->
    </div>
  </section>

  <style>
    .select2-container--default .select2-selection--single {
        height: 48px; 
        border: 1px solid #2F3A8C; 
        border-radius: 0.5rem;
        padding: 0 0.75rem;
        display: flex;
        align-items: center;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: normal;
        padding-left: 0;
        color: #2F3A8C; /* slate-700 */
        font-size: 0.875rem;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100%;
    }

    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #2F3A8C; /* indigo */
        box-shadow: 0 0 0 1px #2F3A8C;
    }

    .select2-dropdown {
        border-radius: 0.5rem;
        border: 1px solid #2F3A8C;
    }

    .select2-results__option--highlighted {
        background-color: #FF6A3D !important;
        color: #1e293b;
    }
  </style>

  <!-- Form Pencarian -->
  <section class="relative -mt-20 z-10">
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-glow p-8 border border-slate-100">
      <form method="get" class="grid md:grid-cols-5 gap-3">
        <input type="text" name="search" value="<?= esc($_GET['search'] ?? '') ?>" class="border border-slate-300 rounded-lg px-4 py-3 w-full input-focus" placeholder="Cari nama...">
        
        <select name="cabor"
                class="select2 border border-slate-300 rounded-lg px-4 py-3 w-full input-focus"
                data-placeholder="Semua Cabor">
            <option value=""></option>
            <?php foreach ($cabor as $c): ?>
                <option value="<?= $c['id_cabor'] ?>"
                    <?= (($_GET['cabor'] ?? '') == $c['id_cabor']) ? 'selected' : '' ?>>
                    <?= esc($c['nama_cabor']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="posisi"
                class="select2 border border-slate-300 rounded-lg px-4 py-3 w-full input-focus"
                data-placeholder="Semua Kategori">
            <option value=""></option>

            <option value="Atlet" <?= (($_GET['posisi'] ?? '') === 'Atlet') ? 'selected' : '' ?>>
                Atlet
            </option>

            <option value="Pelatih" <?= (($_GET['posisi'] ?? '') === 'Pelatih') ? 'selected' : '' ?>>
                Pelatih
            </option>

            <option value="Asisten Pelatih" <?= (($_GET['posisi'] ?? '') === 'Asisten Pelatih') ? 'selected' : '' ?>>
                Asisten Pelatih
            </option>

            <option value="Wasit/Juri" <?= (($_GET['posisi'] ?? '') === 'Wasit/Juri') ? 'selected' : '' ?>>
                Wasit/Juri
            </option>

            <option value="Fisioterapis" <?= (($_GET['posisi'] ?? '') === 'Fisioterapis') ? 'selected' : '' ?>>
                Fisioterapis
            </option>

            <option value="Pemandu Bakat" <?= (($_GET['posisi'] ?? '') === 'Pemandu Bakat') ? 'selected' : '' ?>>
                Pemandu Bakat
            </option>
        </select>

        <select name="level" id="level"
                class="select2 border border-slate-300 rounded-lg px-4 py-3 w-full input-focus"
                data-placeholder="Semua Lisensi">
            <option value=""></option>
            <?php foreach ($levelList as $lvl): ?>
                <option value="<?= $lvl ?>"
                    <?= (($_GET['level'] ?? '') === $lvl) ? 'selected' : '' ?>>
                    Lisensi <?= $lvl ?>
                </option>
            <?php endforeach; ?>
        </select>

        
        <button class="gradient-bg text-white px-4 py-3 rounded-lg font-semibold hover:opacity-90 transition w-full flex items-center justify-center gap-2">
          <i class="bi bi-search"></i> Cari Data
        </button>
      </form>
    </div>
  </section>

  <!-- Hasil Atlet -->
  <?php if ($showAtlet): ?>
  <section class="max-w-6xl mx-auto px-4 py-16">
    <h2 class="font-display text-3xl text-kutimBlue mb-6">Data Atlet</h2>
    <div class="overflow-x-auto bg-white shadow-md rounded-2xl border border-slate-200">
      <table class="min-w-full text-sm text-left text-slate-700">
        <thead class="bg-[#2F3A8C]/20 text-slate-700 uppercase text-xs">
          <tr>
            <th class="px-4 py-3">Nama</th>
            <th class="px-4 py-3">Cabor</th>
            <th class="px-4 py-3">Gender</th>
            <th class="px-4 py-3">Level</th>
            <th class="px-4 py-3">Jenjang</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($atlet)): ?>
            <tr><td colspan="4" class="text-center py-4 text-slate-500">Tidak ada data ditemukan.</td></tr>
          <?php endif; ?>
          <?php foreach ($atlet as $a): ?>
          <tr class="border-b hover:bg-[#FFF1E0] transition">
            <td class="px-4 py-2"><?= esc($a['nama_lengkap']) ?></td>
            <td class="px-4 py-2"><?= esc($a['nama_cabor']) ?></td>
            <td class="px-4 py-2"><?= esc($a['gender']) ?></td>
            <td class="px-4 py-2"><?= esc($a['level']) ?></td>
            <td class="px-4 py-2"><?= esc($a['jenjang']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="mt-4">
      <?= view('Pager/custom_tailwind', ['pager' => $pagerAtlet, 'group' => 'atlet']) ?>
    </div>
  </section>
  <?php endif; ?>

  <!-- Hasil Tenaga Olahraga -->
  <?php if ($showTenaga): ?>
  <section class="max-w-6xl mx-auto px-4 pb-20">
    <h2 class="font-display text-3xl text-kutimBlue mb-6">Data Tenaga Olahraga</h2>
    <div class="overflow-x-auto bg-white shadow-md rounded-2xl border border-slate-200">
      <table class="min-w-full text-sm text-left text-slate-700">
        <thead class="bg-[#2F3A8C]/20 text-slate-700 uppercase text-xs">
          <tr>
            <th class="px-4 py-3">Nama</th>
            <th class="px-4 py-3">Cabor</th>
            <th class="px-4 py-3">Gender</th>
            <th class="px-4 py-3">Posisi</th>
            <th class="px-4 py-3">Level</th>
          </tr>
        </thead>
        <tbody>
          <?php if(empty($tenaga)): ?>
            <tr><td colspan="4" class="text-center py-4 text-slate-500">Tidak ada data ditemukan.</td></tr>
          <?php endif; ?>
          <?php foreach ($tenaga as $t): ?>
          <tr class="border-b hover:bg-[#FFF1E0] transition">
            <td class="px-4 py-2"><?= esc($t['nama_lengkap']) ?></td>
            <td class="px-4 py-2"><?= esc($t['nama_cabor']) ?></td>
            <td class="px-4 py-2"><?= esc($t['gender']) ?></td>
            <td class="px-4 py-2"><?= esc($t['posisi']) ?></td>
            <td class="px-4 py-2"><?= esc($t['level']) ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="mt-4">
      <?= view('Pager/custom_tailwind', ['pager' => $pagerTenaga, 'group' => 'tenaga']) ?>
    </div>  </section>
  <?php endif; ?>

<?php if ($showPrestasi): ?>
<section class="max-w-6xl mx-auto px-4 py-16">
  <h2 class="font-display text-3xl text-kutimBlue mb-6">Data Prestasi</h2>
  <div class="overflow-x-auto bg-white shadow-md rounded-2xl border border-slate-200">
    <table class="min-w-full text-sm text-left text-slate-700">
      <thead class="bg-[#2F3A8C]/20 uppercase text-xs">
        <tr>
          <th class="px-4 py-3">Deskripsi</th>
          <th class="px-4 py-3">Lokasi</th>
          <th class="px-4 py-3">Level</th>
          <th class="px-4 py-3">Cabor</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($prestasi)): ?>
          <tr><td colspan="4" class="text-center py-4 text-slate-500">Tidak ada data ditemukan.</td></tr>
        <?php endif; ?>
        <?php foreach ($prestasi as $p): ?>
        <tr class="border-b hover:bg-[#FFF1E0] transition">
          <td class="px-4 py-2"><?= esc($p['deskripsi']) ?></td>
          <td class="px-4 py-2"><?= esc($p['lokasi']) ?></td>
          <td class="px-4 py-2"><?= esc($p['level']) ?></td>
          <td class="px-4 py-2"><?= esc($p['nama_cabor'] ?? '-') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
    <div class="mt-4">
      <?= view('Pager/custom_tailwind', ['pager' => $pagerPrestasi, 'group' => 'prestasi']) ?>
    </div>
  </section>
<?php endif; ?>


<?php if ($showClub): ?>
<section class="max-w-6xl mx-auto px-4 py-16">
  <h2 class="font-display text-3xl text-kutimBlue mb-6">Data Club</h2>
  <div class="overflow-x-auto bg-white shadow-md rounded-2xl border border-slate-200">
    <table class="min-w-full text-sm text-left text-slate-700">
      <thead class="bg-[#2F3A8C]/20 uppercase text-xs">
        <tr>
          <th class="px-4 py-3">Nama Club</th>
          <th class="px-4 py-3">Pemilik</th>
          <th class="px-4 py-3">Tempat Latihan</th>
          <th class="px-4 py-3">Jumlah Anggota</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($club)): ?>
          <tr><td colspan="4" class="text-center py-4 text-slate-500">Tidak ada data ditemukan.</td></tr>
        <?php endif; ?>
        <?php foreach ($club as $c): ?>
        <tr class="border-b hover:bg-[#FFF1E0] transition">
          <td class="px-4 py-2"><?= esc($c['nama_club']) ?></td>
          <td class="px-4 py-2"><?= esc($c['nama_pemilik']) ?></td>
          <td class="px-4 py-2"><?= esc($c['tempat_latihan'] ?? '-') ?></td>
          <td class="px-4 py-2"><?= esc($c['jumlah_anggota_aktif']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
    <div class="mt-4">
      <?= view('Pager/custom_tailwind', ['pager' => $pagerClub, 'group' => 'club']) ?>
    </div>
  </section>
<?php endif; ?>


<?php if ($showSarana): ?>
<section class="max-w-6xl mx-auto px-4 py-16">
  <h2 class="font-display text-3xl text-kutimBlue mb-6">Data Sarana & Prasarana</h2>
  <div class="overflow-x-auto bg-white shadow-md rounded-2xl border border-slate-200">
    <table class="min-w-full text-sm text-left text-slate-700">
      <thead class="bg-[#2F3A8C]/20 uppercase text-xs">
        <tr>
          <th class="px-4 py-3">Nama Fasilitas</th>
          <th class="px-4 py-3">Tipe</th>
          <th class="px-4 py-3">Lokasi</th>
          <th class="px-4 py-3">Kepemilikan</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($sarana)): ?>
          <tr><td colspan="4" class="text-center py-4 text-slate-500">Tidak ada data ditemukan.</td></tr>
        <?php endif; ?>
        <?php foreach ($sarana as $s): ?>
        <tr class="border-b hover:bg-[#FFF1E0] transition">
          <td class="px-4 py-2"><?= esc($s['nama_fasilitas']) ?></td>
          <td class="px-4 py-2"><?= esc($s['tipe_fasilitas']) ?></td>
          <td class="px-4 py-2"><?= esc($s['lokasi']) ?></td>
          <td class="px-4 py-2"><?= esc($s['kepemilikan']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
    <div class="mt-4">
      <?= view('Pager/custom_tailwind', ['pager' => $pagerSarana, 'group' => 'sarana']) ?>
    </div>
  </section>
<?php endif; ?>


  <!-- FOOTER -->
  <footer class="bg-[#2F3A8C] text-white py-10 bg-gradient-to-r from-[#2F3A8C] to-[#FF6A3D]">
    <div class="container mx-auto px-6 grid md:grid-cols-4 gap-12">
      <div>
        <h3 class="font-bold text-lg mb-3">Tentang</h3>
        <p class="text-sm text-gray-300">SI-OLGA adalah sistem informasi olahraga yang dikembangkan oleh Dispora Kutai Timur untuk mendukung manajemen data dan prestasi olahraga daerah.</p>
      </div>
      <div>
        <h3 class="font-bold text-lg mb-3">Navigasi</h3>
        <ul class="text-sm space-y-2 text-white-300">
          <li><a href="#hero" class="hover:text-[#FFA94D]">Beranda</a></li>
          <li><a href="#tentang" class="hover:text-[#FFA94D]">Tentang</a></li>
          <li><a href="#pejabat" class="hover:text-[#FFA94D]">Pejabat</a></li>
          <li><a href="#berita" class="hover:text-[#FFA94D]">Berita</a></li>
        </ul>
      </div>
      <div>
        <h3 class="font-bold text-lg mb-3">Kontak</h3>
        <p class="text-sm text-white-300">Dinas Pemuda dan Olahraga Kutai Timur</p>
        <p class="text-sm text-white-300">Jl. Soekarno Hatta, Sangatta</p>
        <p class="text-sm text-white-300">Email: dispora@kutimkab.go.id</p>
      </div>
      <div>
        <h3 class="font-bold text-lg mb-3">Statistik</h3>
        <!-- <p class="text-sm text-gray-300">Dashboard</p> -->
        <a id="login-btn-desktop" href="<?= base_url('admin/dashboard') ?>"
          class="px-4 py-2 rounded-xl font-semibold text-sm text-white-300 bg-gradient-to-r from-[#2F3A8C] to-[#2F3A8C] hover:opacity-90">
          Dashboard
        </a>
      </div>
    </div>
    <div class="text-center text-white-400 text-sm mt-10 border-t border-white-500 pt-4">
      &copy; 
      <!-- <?= date('Y') ?>  -->
      <i>
        Dinas Pemuda dan Olahraga Kutai Timur. All Rights Reserved
      </i>
    </div>
  </footer>

  <script>
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
      const navbar = document.getElementById('navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('bg-white', 'shadow-md');
        navbar.classList.remove('bg-transparent');
        navbar.querySelectorAll('a').forEach(a => a.classList.add('text-kutimWh'));
      } else {
        navbar.classList.remove('bg-white', 'shadow-md');
        navbar.classList.add('bg-transparent');
        navbar.querySelectorAll('a').forEach(a => a.classList.remove('text-kutimBlue'));
      }
    });
  </script>

<script>
$(document).ready(function () {
    $('.select2').each(function () {
        $(this).select2({
            placeholder: $(this).data('placeholder'),
            allowClear: true,
            width: '100%'
        });
    });
});
</script>


</body>
</html>
