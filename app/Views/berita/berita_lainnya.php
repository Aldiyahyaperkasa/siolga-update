<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Berita Lainnya — Dispora Kutim</title>
  <link rel="icon" href="<?= base_url('image/dispora-color.png') ?>" type="image/png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://kit.fontawesome.com/a2e0e6cfd9.js" crossorigin="anonymous"></script>
  <style>
    html {
      scroll-behavior: smooth;
    }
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

<body class="text-gray-800 bg-[#FFF1E0]">

<!-- ===================== NAVBAR ===================== -->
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
    <nav id="desktop-nav" class="hidden md:flex items-center gap-6 z-50 font-medium">
      <a href="<?= base_url('/') ?>" class="text-white text-kutimBlue">Home</a>
      <a href="<?= base_url('berita') ?>" class="text-white hover:text-kutimBlue">berita lainnya</a>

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
      <a href="<?= base_url('berita') ?>" class="text-white hover:text-kutimBlue">berita lainnya</a>

      <!-- Masuk ada di mobile menu (optional) -->
      <!-- <a href="<?= base_url('admin/dashboard') ?>" class="w-11/12 text-center py-3 rounded-lg font-semibold bg-gradient-to-r from-[#2F3A8C] to-[#2F3A8C] text-white">
        Masuk
      </a> -->
      <!-- small close hint -->
      <button id="mobile-close-hint" class="mt-2 text-white/70 text-xs">Ketuk ikon X untuk menutup</button>
    </div>
  </div>
</header>

<!-- ===================== STYLES (unik & aman untuk menggantikan css navbar lama) ===================== -->
<style>
  /* reset/clear prior navbar background issues */
  #siolga-navbar { 
    background-color: #FF6A3D; 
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
  /* initial transparent look (logo on banner). Later JS will toggle .siolga-on-scroll */
  #siolga-navbar .max-w-7xl { position: relative; z-index: 60; }

  /* mobile menu hidden/visible states (we animate translateY) */
  #mobile-menu-alt[aria-hidden="true"] { transform: translateY(-100%); }
  #mobile-menu-alt[aria-hidden="false"] { transform: translateY(0%); }

  /* on-scroll class: warna peach + subtle shadow */
  #siolga-navbar.siolga-on-scroll { background-color: rgba(255,106,61,0.95); box-shadow: 0 6px 18px rgba(0,0,0,0.12); transition: background-color .25s ease; }

  /* make sure desktop nav links are visible and styled */
  #desktop-nav a { color: #ffffff; text-decoration: none; }

  /* Force-hide desktop nav on small screens (backup in case tailwind classes fail) */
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

    // SCROLL: toggle header background when scroll > 60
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
      // prevent body scroll while menu open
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

    // close when tap backdrop area (outside links)
    mobileBackdrop.addEventListener('click', (e) => {
      // if user clicks exactly the backdrop container (not the links), close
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


  <!-- Berita Grid -->
  <section class="py-16">
    <div class="container mx-auto px-6">
    <h2 class="text-3xl text-center font-bold text-[#2F3A8C] mb-10">Semua <span class="gradient-text">Berita Terkini</span></h2>

      <?php if (empty($berita)): ?>
        <div class="text-center text-gray-500">
          <i class="bi bi-emoji-frown text-4xl mb-2"></i><br>
          Belum ada berita yang dipublikasikan.
        </div>
      <?php else: ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        <?php foreach ($berita as $b): ?>
          <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all overflow-hidden group">
            <div class="relative">
              <img src="<?= base_url('uploads/berita/' . $b['gambar']) ?>" alt="<?= esc($b['judul']) ?>" class="w-full h-52 object-cover group-hover:scale-105 transition-transform duration-500">
              <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
            </div>
            <div class="p-5">
              <h3 class="text-xl font-semibold text-[#2F3A8C] mb-2 line-clamp-2"><?= esc($b['judul']) ?></h3>
              <?php if (!empty($b['sumber'])): ?>
                <p class="text-sm text-[#FF6A3D] mb-2">Sumber: <?= esc($b['sumber']) ?></p>
              <?php endif; ?>

              <p class="text-sm text-gray-600 mb-3 leading-relaxed">
                <?= esc(substr(strip_tags($b['isi_berita']), 0, 120)) ?>...
              </p>
              <div class="flex justify-between items-center text-xs text-gray-500">
                <span><i class="bi bi-person-circle"></i> <?= esc($b['penulis']) ?: 'Dispora Kutim' ?></span>
                <span><i class="bi bi-calendar-event"></i> <?= date('d M Y', strtotime($b['tanggal_publish'])) ?></span>
              </div>


              <div class="mt-4 text-right">
                <?php if (!empty($b['url_eksternal'])): ?>
                  <a href="<?= esc($b['url_eksternal']) ?>" target="_blank" 
                    class="inline-block text-sm text-[#2F3A8C] hover:text-[#4353C3] font-medium">
                    Kunjungi Sumber →
                  </a>
                <?php else: ?>
                  <a href="<?= base_url('berita/detail/' . $b['id_berita']) ?>" 
                    class="inline-block text-sm text-[#2F3A8C] hover:text-[#4353C3] font-medium">
                    Baca Selengkapnya →
                  </a>
                <?php endif; ?>
              </div>

              

            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
  </section>

<!-- ===================== FOOTER ===================== -->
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


</body>
</html>
