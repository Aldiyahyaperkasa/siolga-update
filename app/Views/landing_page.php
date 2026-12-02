<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SIOLGA Kutim - Sistem Informasi Olahraga Dispora Kutai Timur</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <meta name="description" content="SIOLGA (Sistem Informasi Olahraga) adalah platform resmi Dispora Kutai Timur untuk manajemen data atlet, club, prestasi, dan sarana olahraga di Kabupaten Kutai Timur.">
  <meta name="keywords" content="SIOLGA, SIOLGA Kutim, Dispora Kutai Timur, Olahraga Kutai Timur, Data Atlet Kutim, Prestasi Olahraga Kutim">
  <meta name="author" content="Dispora Kutai Timur">
  <meta name="robots" content="index, follow">
  
  <!-- Open Graph (Untuk Share Medsos) -->
  <meta property="og:title" content="SIOLGA Kutim - Sistem Informasi Olahraga">
  <meta property="og:description" content="Manajemen data olahraga terpadu Kabupaten Kutai Timur.">
  <meta property="og:image" content="<?= base_url('image/dispora-color.png') ?>">
  <meta property="og:url" content="<?= current_url() ?>">
  <meta property="og:type" content="website">

  <link rel="icon" href="<?= base_url('image/dispora-color.png') ?>" type="image/png">
  
  <!-- Preconnect untuk mempercepat loading external resource -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://cdn.jsdelivr.net">


  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a2e0e6cfd9.js" crossorigin="anonymous"></script>
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <link rel="canonical" href="https://siolga-dispora.kutaitimurkab.go.id/" />

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "GovernmentOrganization",
    "name": "Sistem Informasi Olahraga (SIOLGA) DISPORA Kutai Timur",
    "url": "https://siolga-dispora.kutaitimurkab.go.id/",
    "parentOrganization": {
      "@type": "GovernmentOrganization",
      "name": "Dinas Pemuda dan Olahraga Kabupaten Kutai Timur"
    }
  }
  </script>

  <link
    href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;500;600;700&display=swap"
    rel="stylesheet"
  />
  <link
    href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet"
  />


  <style>
    body {
      font-family: "Montserrat", sans-serif;
      font-weight: 400;
    }    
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
    /* Modal backdrop */
    .modal {
      background-color: rgba(0, 0, 0, 0.8);
    }


    /* Animasi Spinner */
    .loader {
      border: 5px solid #f3f3f3;
      border-top: 5px solid #FFA94D; /* Warna khas dispora */
      border-radius: 50%;
      width: 50px;
      height: 50px;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Animasi hilang (fade-out) */
    #loading-screen.fade-out {
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.8s ease, visibility 0.8s ease;
    }    

    /* Pastikan menu desktop tidak tampil di mobile */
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


<!-- LOADING SCREEN -->
<div id="loading-screen" class="fixed inset-0 z-50 flex items-center justify-center bg-white">
  <img 
    src="<?= base_url('image/dispora-color.png') ?>" 
    width="120"
    height="120"
    alt="Logo SIOLGA Kutim"
  >

  <!-- Optional: Tambahkan animasi spinner -->
  <div class="absolute inset-0 flex flex-col items-center justify-center text-white">
    <img src="<?= base_url('image/loading-screen/LOGOSIOLGA.png') ?>" loading="lazy" class="w-40 mb-4" alt="Logo Dispora">
    <div class="loader"></div>
  </div>
</div>


<body class="text-gray-800 bg-white">


<!-- NAVBAR -->
<header id="siolga-navbar" class="fixed top-0 left-0 w-full z-50">
  <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
    <!-- LOGO (selalu tampil) -->
    <a href="<?= base_url('/') ?>" class="flex items-center gap-3 z-50">
      <img src="<?= base_url('image/dispora-color.png') ?>" loading="lazy" class="h-10" alt="Logo SIOLGA Kutim Dispora Kutai Timur">
      <div class="leading-tight">
        <h1 class="text-white font-semibold text-lg">SI-OLGA Kutim</h1>
        <p class="text-xs text-white/80">Dispora Kutai Timur</p>
      </div>
    </a>

    <!-- Desktop nav (hidden on mobile) -->
    <nav id="desktop-nav" class="hidden md:flex items-center gap-6 z-50 font-bold">
      <a href="#tentang" class="text-white">Tentang</a>
      <a href="#pejabat" class="text-white">Pejabat</a>
      <a href="#statistik" class="text-white">Statistik</a>
      <a href="#berita" class="text-white">Berita</a>
      <a href="#fasilitas" class="text-white">Fasilitas</a>
      <a href="<?= base_url('pencarian-data') ?>" class="text-white">Pencarian Data</a>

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
    <div id="mobile-backdrop" class="w-full h-screen bg-[#2F3A8C]/95 backdrop-blur-md flex flex-col items-center pt-24 space-y-4 font-medium">
      <a href="#tentang" class="w-11/12 text-center py-3 rounded-lg text-white">Tentang</a>
      <a href="#pejabat" class="w-11/12 text-center py-3 rounded-lg text-white">Pejabat</a>
      <a href="#statistik" class="w-11/12 text-center py-3 rounded-lg text-white">Statistik</a>
      <a href="#berita" class="w-11/12 text-center py-3 rounded-lg text-white">Berita</a>
      <a href="#fasilitas" class="w-11/12 text-center py-3 rounded-lg text-white">Fasilitas</a>
      <a href="<?= base_url('pencarian-data') ?>" class="w-11/12 text-center py-3 rounded-lg text-white">Pencarian Data</a>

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
  /* reset/clear prior navbar background issues */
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
    color: #FF6A3D;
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

<!-- SCRIPT (toggle + scroll + close on link click) -->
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



<!-- HERO SECTION (Revisi Responsive) -->
<section id="hero" class="relative w-full flex items-center justify-center overflow-hidden bg-[#2F3A8C]">
  <h1 class="sr-only">
    SIOLGA Kutim - Sistem Informasi Olahraga Dispora Kutai Timur
  </h1>
  <!-- Gambar ditampilkan penuh sesuai rasio aslinya -->
  <img 
    src="<?= base_url('image/BANNER SI OLGA.jpg') ?>" 
    alt="Banner SI OLGA"
    class="w-full h-auto object-contain md:object-cover md:h-screen transition-all duration-500"
    loading="lazy"
  >
    

  <!-- Lapisan overlay gelap
  <div class="absolute inset-0 bg-black bg-opacity-60"></div>
  
  Konten utama
  <div class="relative text-center text-white px-6 z-10">
    <h1 class="text-4xl md:text-6xl font-extrabold mb-4 tracking-wide drop-shadow-lg">
      <span class="gradient-text">Selamat Datang</span> di SI-OLGA Kutim
    </h1>
    <p class="text-lg md:text-xl mb-6 text-gray-200 drop-shadow-sm">
      Sistem Informasi Olahraga — Dinas Pemuda dan Olahraga Kabupaten Kutai Timur
    </p>
    <a href="#tentang" class="gradient-btn text-white px-8 py-3 rounded-full font-semibold hover:opacity-90 transition">
      Jelajahi Sekarang
    </a>
  </div> -->
</section>


<!-- TENTANG SECTION -->
<section id="tentang" class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-6 sm:px-10 lg:px-20 grid grid-cols-1 md:grid-cols-1 gap-10 items-center">
    
    <!-- KONTEN TEKS -->
    <div data-aos="fade-right" class="text-center md:text-left space-y-4">
      <h2 class="font-display text-center text-3xl md:text-4xl text-[#2F3A8C] font-bold">
        Tentang <span class="gradient-text text-[#FF6A3D]">SI-OLGA</span>
      </h2>
      <p class="text-slate-700 leading-relaxed text-base md:text-lg">
        SI-OLGA (Sistem Informasi Olahraga) Kutai Timur merupakan platform digital yang dikembangkan oleh Dinas Kepemudaan dan Olahraga Kabupaten Kutai Timur untuk mempermudah pengelolaan data olahraga di wilayah Kutai Timur. Sistem ini mencakup data atlet, fasilitas, pelatih, serta prestasi olahraga dengan tampilan yang modern dan informatif.
      </p>
      <p class="text-slate-700 leading-relaxed text-base md:text-lg">
        Melalui SI-OLGA, diharapkan pengelolaan data olahraga menjadi lebih cepat, akurat, dan transparan.
      </p>
    </div>

    <!-- KONTEN GAMBAR -->
    <!-- <div data-aos="fade-left" class="flex justify-center md:justify-end">
      <img 
        src="<?= base_url('image/olahraga-illustration.png') ?>" 
        alt="Tentang SI-OLGA" 
        class="rounded-2xl shadow-xl w-full max-w-md md:max-w-lg lg:max-w-xl object-contain"
      >
    </div> -->

  </div>
</section>


<!-- PEJABAT SECTION -->
<section 
  id="pejabat" 
  class="relative py-20 bg-gradient-to-br from-[#FFF1E0]/5 to-[#FFE1C4]/5 overflow-hidden font-[Montserrat]">

  <!-- BACKGROUND IMAGE -->
  <div class="absolute inset-0">
    <img 
      src="<?= base_url('image/loading-screen/BGSECTION2.png') ?>" 
      alt="Background Section"
      class="w-full h-full object-cover opacity-50 md:opacity-60"
      loading="lazy">
  </div>

  <!-- OVERLAY -->
  <div class="absolute inset-0 bg-gradient-to-br from-[#FFEAD8]/60 to-[#FFEAD8]/60"></div>

  <!-- KONTEN -->
  <div class="relative container mx-auto px-6">
    <!-- <h2 class="text-4xl font-extrabold text-center text-[#2F3A8C] mb-16 tracking-wide">
      Pejabat <span class="text-[#FFA94D]">Dispora Kutim</span>
    </h2> -->

    <!-- GRID -->
    <div class="grid grid-cols-1 md:grid-cols-3 items-center gap-10">

      <!-- LEFT SIDE -->
      <div class="text-center md:text-left space-y-6 order-2 md:order-1">
        <div id="quoteBox" class="transition-all duration-500">
          <p class="text-2xl italic text-[#2F3A8C] font-semibold leading-relaxed">
            “Kolaborasi adalah kunci dalam membangun ekosistem olahraga.”
          </p>
          <h3 id="quoteNama" class="mt-6 text-[#2F3A8C] font-bold text-xl uppercase tracking-wider">
            Basuki Isnawan S.HUT.
          </h3>
          <h5 id="quoteJabatan" class="text-[#FF6A3D] font-medium mt-1 text-base tracking-wide">
            Kadispora Kutai Timur
          </h5>
        </div>
        <div class="mx-auto md:mx-0 w-24 h-1 bg-[#FF6A3D] rounded-full mt-4"></div>
      </div>

      <!-- FOTO UTAMA (TANPA BACKGROUND) -->
      <div class="flex justify-center items-end order-1 md:order-2 relative">
        <div class="relative w-full max-w-md md:max-w-lg lg:max-w-xl overflow-visible">
          <img 
            id="fotoUtama" 
            src="<?= base_url('image/KADISPORA.png') ?>" 
            loading="lazy"
            alt="Pejabat" 
            class="w-full object-contain relative z-10 
                  transition-all duration-500 
                  drop-shadow-[0_10px_25px_rgba(0,0,0,0.25)]"
            style="margin-bottom: -7rem;"
          >
        </div>
      </div>

      <style>
        @media (max-width: 768px) {
          #fotoUtama {
            margin-bottom: -2rem !important;
          }
        }
      </style>


      <!-- THUMBNAILS -->
      <!-- THUMBNAILS -->
      <div class="grid grid-cols-4 justify-center md:justify-end gap-5 order-3">
        <?php
        $pejabat = [
          [
            'nama' => 'Rizali Hadi, S.I.P.',
            'thumb' => 'pejabat/SEKDA.png',
            'utama' => 'SEKDA.png',
            'quote' => '“Pembinaan berkelanjutan adalah fondasi prestasi olahraga.”',
            'jabatan' => 'Sekretaris Daerah Kutai Timur'
          ],
          [
            'nama' => 'Drs. H. Ardiansyah Sulaiman, M.Si.',
            'thumb' => 'pejabat/BUPATI-KUTIM.png',
            'utama' => 'BUPATI-KUTIM.png',
            'quote' => '“Kami mendukung SIOLGA Kutim untuk kemajuan olahraga Kutim!”',
            'jabatan' => 'Bupati Kutai Timur'
          ],
          [
            'nama' => 'H. Mahyunadi, SE, M.Si.',
            'thumb' => 'pejabat/WAKIL-BUPATI.png',
            'utama' => 'WAKIL-BUPATI.png',
            'quote' => '“Digitalisasi data olahraga menuju prestasi berkelanjutan.”',
            'jabatan' => 'Wakil Bupati Kutai Timur'
          ],          
          [
            'nama' => 'Basuki Isnawan S.HUT.',
            'thumb' => 'pejabat/KADISPORA.png',
            'utama' => 'KADISPORA.png',
            'quote' => '“Kolaborasi adalah kunci dalam membangun ekosistem olahraga.”',
            'jabatan' => 'Kadispora Kutai Timur',
          ],
        ];

        foreach ($pejabat as $index => $p): ?>
          <button 
            class="thumbnail relative w-20 h-20 md:w-24 md:h-24 rounded-full overflow-hidden ring-4 ring-transparent hover:ring-[#2F3A8C] transition-all duration-300 group"
            data-img="<?= base_url('image/' . $p['utama']) ?>"
            data-nama="<?= htmlspecialchars($p['nama']) ?>"
            data-quote="<?= htmlspecialchars($p['quote']) ?>"
            data-jabatan="<?= htmlspecialchars($p['jabatan']) ?>"
            <?= $index === 3 ? 'data-active="true"' : '' ?>
          >
            <!-- FOTO -->
            <img 
              src="<?= base_url('image/' . $p['thumb']) ?>" 
              loading="lazy"
              alt="<?= $p['nama'] ?>" 
              class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
            >

            <!-- OVERLAY MENGISI -->
            <!-- <div class="absolute inset-0 bg-[#FFA94D]/60 opacity-0 rounded-full fill-overlay"></div> -->
            <div class="absolute inset-0 bg-[#FF6A3D]/80 backdrop-blur-[1px] opacity-0 rounded-full fill-overlay"></div>

          </button>
        <?php endforeach; ?>
      </div>

    </div>
  </div>


<style>
/* Efek "mengisi daya" */
@keyframes fillUp {
  0% {
    transform: translateY(100%);
    opacity: 0.2;
  }
  100% {
    transform: translateY(0%);
    opacity: 0.6;
  }
}

.fill-overlay {
  transform: translateY(100%);
  transition: opacity 0.3s ease;
}

.thumbnail:hover .fill-overlay {
  animation: fillUp 0.4s ease-out forwards;
}

#fotoUtama {
  transition: opacity 0.5s ease, transform 0.4s ease;
}
</style>


  <!-- SCRIPT -->
<script>
// === PRELOAD GAMBAR PEJABAT SECEPAT MUNGKIN ===
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.thumbnail').forEach(btn => {
    const preloadImg = new Image();
    preloadImg.src = btn.dataset.img;
  });
});

// KLIK UNTUK GANTI FOTO DAN QUOTE 
document.addEventListener('DOMContentLoaded', () => {
  const fotoUtama = document.getElementById('fotoUtama');
  const quoteBox = document.getElementById('quoteBox');

  document.querySelectorAll('.thumbnail').forEach(btn => {
    btn.addEventListener('click', () => {
      const nama = btn.dataset.nama;
      const quote = btn.dataset.quote;
      const jabatan = btn.dataset.jabatan;
      const imgUtama = btn.dataset.img;

      // gambar yang diklik = fotoUtama.src maka hentikan
      if (fotoUtama.src.includes(imgUtama)) return;

      // efek transisi keluar
      fotoUtama.classList.add('opacity-0', 'scale-95');
      quoteBox.classList.add('opacity-0', 'translate-y-2');

      // reload gambar baru | prioritas utama
      const imgBaru = new Image();
      imgBaru.src = imgUtama;
      imgBaru.decoding = 'async';
      imgBaru.loading = 'eager';

      imgBaru.onload = () => {
        fotoUtama.src = imgUtama;
        document.querySelector('#quoteBox p').innerText = quote;
        document.getElementById('quoteNama').innerText = nama;
        document.getElementById('quoteJabatan').innerText = jabatan;

        // Fade-in ulang
        fotoUtama.classList.remove('opacity-0', 'scale-95');
        quoteBox.classList.remove('opacity-0', 'translate-y-2');
      };

      // Highlight thumbnail aktif
      document.querySelectorAll('.thumbnail').forEach(el => el.classList.remove('ring-[#2F3A8C]'));
      btn.classList.add('ring-[#2F3A8C]');
    });
  });
});
</script>



</section>



<!-- STATISTIK SECTION -->
<section id="statistik" class="py-20 bg-white">
  <div class="container mx-auto px-6 text-center">
    <h2 class="text-3xl font-bold text-[#2F3A8C] mb-12">
      Statistik <span class="gradient-text">Olahraga Kutim</span>
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-6 gap-6">
      
      <a href="<?= base_url('pencarian-data') ?>"
        class="p-6 bg-[#2F3A8C] text-white rounded-2xl shadow-lg hover:scale-105 transform transition">
        <h3 class="text-3xl font-bold"><?= $counts['cabor'] ?></h3>
        <p>IOCO</p>
      </a>

      <a href="<?= base_url('pencarian-data?tipe=atlet') ?>" class="p-6 bg-[#FFA94D] text-white rounded-2xl shadow-lg hover:scale-105 transform transition">
        <h3 class="text-3xl font-bold"><?= $counts['atlet'] ?></h3>
        <p>Atlet</p>
      </a>

      <a href="<?= base_url('pencarian-data?tipe=prestasi') ?>" class="p-6 bg-[#FF6A3D] text-white rounded-2xl shadow-lg hover:scale-105 transform transition">
        <h3 class="text-3xl font-bold"><?= $counts['prestasi'] ?></h3>
        <p>Prestasi</p>
      </a>

      <a href="<?= base_url('pencarian-data?tipe=club') ?>" class="p-6 bg-[#2F3A8C] text-white rounded-2xl shadow-lg hover:scale-105 transform transition">
        <h3 class="text-3xl font-bold"><?= $counts['club'] ?></h3>
        <p>Club</p>
      </a>

      <a href="<?= base_url('pencarian-data?tipe=sarana') ?>" class="p-6 bg-[#FF6A3D] text-white rounded-2xl shadow-lg hover:scale-105 transform transition">
        <h3 class="text-3xl font-bold"><?= $counts['sarana'] ?></h3>
        <p>Sarana</p>
      </a>

      <a href="<?= base_url('pencarian-data?tipe=tenaga') ?>" class="p-6 bg-[#FFA94D] text-white rounded-2xl shadow-lg hover:scale-105 transform transition">
        <h3 class="text-3xl font-bold"><?= $counts['tenaga_olahraga'] ?></h3>
        <p>Tenaga Olahraga</p>
      </a>
    </div>

    <!-- statistik cabor -->
    <h2 class="text-3xl font-bold text-[#2F3A8C] mb-8 text-center" style="margin-top: 100px;">
      Grafik Per Cabang Olahraga
    </h2>

    <div class="bg-white p-6 rounded-2xl shadow h-[600px] overflow-x-auto">
      <div id="chartWrapper" class="h-[500px]">
        <canvas id="chartCabor"></canvas>
      </div>
    </div>

    
    <script>
    const caborLabels = <?= json_encode(array_column($statistikCabor, 'kode_cabor')) ?>;
    const caborData   = <?= json_encode(array_column($statistikCabor, 'total_atlet')) ?>;

    const wrapper = document.getElementById('chartWrapper');

    function setChartWidth() {
      const screenWidth = window.innerWidth;

      if (screenWidth < 1024) {
        wrapper.style.minWidth = (caborLabels.length * 90) + 'px';
      } 
      else {
        wrapper.style.minWidth = '100%';
      }
    }

    setChartWidth();
    window.addEventListener('resize', setChartWidth);

    new Chart(document.getElementById('chartCabor'), {
      type: 'line',
      data: {
        labels: caborLabels,
        datasets: [{
          label: 'Total Atlet',
          data: caborData,
          borderColor: '#2F3A8C',
          backgroundColor: 'rgba(47,58,140,0.15)',
          borderWidth: 3,
          tension: 0.4,
          fill: true,
          pointBackgroundColor: '#FF6A3D',
          pointRadius: 4
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,

        layout: {
          padding: {
            bottom: 80
          }
        },

        scales: {
          x: {
            ticks: {
              autoSkip: false,
              maxRotation: 60,
              minRotation: 60,
              padding: 10,
              font: { size: 10 }
            }
          },
          y: {
            beginAtZero: true
          }
        }
      }
    });
    </script>

    <!-- statistik club -->
    <h2 class="text-3xl font-bold text-[#2F3A8C] mb-8 text-center" style="margin-top: 100px;">
      Grafik Jumlah Club Per Cabang Olahraga
    </h2>

    <div class="bg-white p-6 rounded-2xl shadow overflow-x-auto mb-12">
      <div id="chartClubWrapper" class="h-[500px]">
        <canvas id="chartClubCabor"></canvas>
      </div>
    </div>

    <script>
    const clubCaborLabels = <?= json_encode(array_column($statistikClubCabor, 'kode_cabor')) ?>;
    const clubCaborData   = <?= json_encode(array_column($statistikClubCabor, 'total_club')) ?>;

    const clubWrapper = document.getElementById('chartClubWrapper');

    function setClubChartWidth() {
      const screenWidth = window.innerWidth;

      if (screenWidth < 1024) {
        clubWrapper.style.minWidth = (clubCaborLabels.length * 80) + 'px';
      } 
      else {
        clubWrapper.style.minWidth = '100%';
      }
    }

    setClubChartWidth();
    window.addEventListener('resize', setClubChartWidth);

    new Chart(document.getElementById('chartClubCabor'), {
      type: 'bar',
      data: {
        labels: clubCaborLabels,
        datasets: [{
          label: 'Jumlah Club',
          data: clubCaborData,
          backgroundColor: '#FF6A3D',
          hoverBackgroundColor: '#FFA94D',
          borderRadius: 10,
          barThickness: 30
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,

        layout: {
          padding: {
            bottom: 70 
          }
        },

        plugins: {
          legend: {
            labels: {
              color: '#2F3A8C',
              font: { weight: 'bold' }
            }
          }
        },

        scales: {
          x: {
            ticks: {
              autoSkip: false,
              maxRotation: 60,
              minRotation: 60,
              font: { size: 10 }
            }
          },
          y: {
            beginAtZero: true,
            ticks: { precision: 0 }
          }
        }
      }
    });
    </script>

    <!-- statistik level -->
    <h2 class="text-3xl font-bold text-[#2F3A8C] mb-12 text-center" style="margin-top: 100px;">
      Statistik Level Atlet & Tenaga Olahraga
    </h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
    
      <!-- ATLET -->
      <div class="text-center">
        <h3 class="font-bold mb-4">Atlet</h3>
        <canvas id="donutAtlet"></canvas>
      </div>
    
      <!-- PELATIH -->
      <div class="text-center">
        <h3 class="font-bold mb-4">Pelatih</h3>
        <canvas id="donutPelatih"></canvas>
      </div>
    
      <!-- ASISTEN PELATIH -->
      <div class="text-center">
        <h3 class="font-bold mb-4">Asisten Pelatih</h3>
        <canvas id="donutAsisten"></canvas>
      </div>
    
      <!-- WASIT / JURI -->
      <div class="text-center">
        <h3 class="font-bold mb-4">Wasit / Juri</h3>
        <canvas id="donutWasit"></canvas>
      </div>
    
      <!-- PEMANDU BAKAT -->
      <div class="text-center">
        <h3 class="font-bold mb-4">Pemandu Bakat</h3>
        <canvas id="donutBakat"></canvas>
      </div>
    
    </div>


    <script>
    const labels = [
      'Daerah Level 1',
      'Daerah Level 2',
      'Nasional',
      'Internasional'
    ];
    
    const donutColors = [
      '#2F3A8C',
      '#4C63D2',
      '#FF6A3D',
      '#FFA94D'
    ];
    
    function donut(id, data) {
      const total = data.reduce((a, b) => a + b, 0);
      const ctx = document.getElementById(id);
    
      const isEmpty = total === 0;
    
      new Chart(ctx, {
        type: 'doughnut',
        data: {
          labels: isEmpty ? ['Belum ada data'] : labels,
          datasets: [{
            data: isEmpty ? [1] : data,
            backgroundColor: isEmpty
              ? ['#E5E7EB']   // abu-abu modern
              : donutColors,
            borderWidth: 3,
            borderColor: '#ffffff'
          }]
        },
        options: {
          cutout: '65%',
          responsive: true,
          plugins: {
            legend: {
              position: 'bottom',
              labels: {
                color: '#2F3A8C',
                font: { weight: 'bold' }
              }
            },
            tooltip: {
              enabled: !isEmpty
            }
          }
        },
        plugins: isEmpty ? [emptyTextPlugin] : []
      });
    }
    
    /* ======================
     * PLUGIN TEKS TENGAH
     * ====================== */
    const emptyTextPlugin = {
      id: 'emptyText',
      afterDraw(chart) {
        const { ctx, width, height } = chart;
        ctx.save();
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.font = 'bold 14px sans-serif';
        ctx.fillStyle = '#9CA3AF';
        ctx.fillText('Belum ada data', width / 2, height / 2);
        ctx.restore();
      }
    };
    
    /* ======================
     * DONAT ATLET
     * ====================== */
    donut('donutAtlet', [
      <?= $atletLevel['Daerah Level 1'] ?>,
      <?= $atletLevel['Daerah Level 2'] ?>,
      <?= $atletLevel['Nasional'] ?>,
      <?= $atletLevel['Internasional'] ?>
    ]);
    
    /* ======================
     * DONAT PELATIH
     * ====================== */
    donut('donutPelatih', [
      <?= $tenagaLevel['Pelatih']['Daerah Level 1'] ?>,
      <?= $tenagaLevel['Pelatih']['Daerah Level 2'] ?>,
      <?= $tenagaLevel['Pelatih']['Nasional'] ?>,
      <?= $tenagaLevel['Pelatih']['Internasional'] ?>
    ]);
    
    /* ======================
     * DONAT ASISTEN PELATIH
     * ====================== */
    donut('donutAsisten', [
      <?= $tenagaLevel['Asisten Pelatih']['Daerah Level 1'] ?>,
      <?= $tenagaLevel['Asisten Pelatih']['Daerah Level 2'] ?>,
      <?= $tenagaLevel['Asisten Pelatih']['Nasional'] ?>,
      <?= $tenagaLevel['Asisten Pelatih']['Internasional'] ?>
    ]);
    
    /* ======================
     * DONAT WASIT / JURI
     * ====================== */
    donut('donutWasit', [
      <?= $tenagaLevel['Wasit/Juri']['Daerah Level 1'] ?>,
      <?= $tenagaLevel['Wasit/Juri']['Daerah Level 2'] ?>,
      <?= $tenagaLevel['Wasit/Juri']['Nasional'] ?>,
      <?= $tenagaLevel['Wasit/Juri']['Internasional'] ?>
    ]);
    
    /* ======================
     * DONAT PEMANDU BAKAT
     * ====================== */
    donut('donutBakat', [
      <?= $tenagaLevel['Pemandu Bakat']['Daerah Level 1'] ?>,
      <?= $tenagaLevel['Pemandu Bakat']['Daerah Level 2'] ?>,
      <?= $tenagaLevel['Pemandu Bakat']['Nasional'] ?>,
      <?= $tenagaLevel['Pemandu Bakat']['Internasional'] ?>
    ]);
    </script>

  </div>
</section>


<!-- BERITA SECTION -->
<section 
  id="berita" 
  class="relative py-20 bg-[#FFF1E0] overflow-hidden">

  <!-- BACKGROUND IMAGE -->
  <div class="absolute inset-0">
    <img 
      src="<?= base_url('image/loading-screen/BGSECTION1.png') ?>" 
      loading="lazy"
      alt="Background Berita"
      class="w-full h-full object-cover opacity-50 md:opacity-60">
  </div>

  <!-- OVERLAY GRADIENT -->
  <!-- <div class="absolute inset-0 bg-gradient-to-b from-white/60 via-[#FFF1E0]/40 to-[#FFE1C4]/30"></div> -->
  <div class="absolute inset-0 bg-gradient-to-br from-[#FFEAD8]/60 to-[#FFEAD8]/60"></div>


  <!-- KONTEN BERITA -->
  <div class="relative container mx-auto px-6 text-center">
    <h2 class="text-3xl font-bold text-[#2F3A8C] mb-10">
      Berita <span class="gradient-text">Terbaru</span>
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <?php foreach($berita as $b): ?>
      <div class="bg-white/90 backdrop-blur-sm shadow-lg rounded-2xl overflow-hidden hover:shadow-xl transition-all duration-300 border border-white/40">
      <?php
      $gambarBerita = !empty($b['gambar']) && file_exists(FCPATH . 'uploads/berita/' . $b['gambar'])
          ? base_url('uploads/berita/' . $b['gambar'])
          : base_url('image/dispora-color.png');
      ?>

      <img 
        src="<?= $gambarBerita ?>" 
        loading="lazy"
        alt="<?= esc($b['judul']) ?>"
        class="w-full h-52 object-cover bg-white p-2">        
        <div class="p-5 text-left">
          <!-- <h3 class="text-lg font-semibold text-[#2F3A8C] mb-2"><?= esc($b['judul']) ?></h3> -->
          <a href="<?= esc($b['url_eksternal']) ?>" target="_blank">
            <h3 class="text-lg font-semibold text-[#2F3A8C] mb-1"><?= esc($b['judul']) ?></h3>
          </a>
          <?php if ($b['sumber']): ?>
            <p class="text-xs text-[#FF6A3D] mb-2">Sumber: <?= esc($b['sumber']) ?></p>
          <?php endif; ?>
          <p class="text-sm text-gray-700 mb-3 leading-relaxed">
            <?= esc(substr(strip_tags($b['isi_berita']), 0, 100)) ?>...
          </p>
          <p class="text-xs text-gray-500"><?= date('d M Y', strtotime($b['tanggal_publish'])) ?></p>

        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Tombol -->
    <div class="mt-10">
      <a href="<?= base_url('berita') ?>" class="inline-block bg-[#2F3A8C] text-white px-6 py-3 rounded-full hover:bg-[#4353C3] transition">
        Lihat Berita Lainnya
      </a>
    </div>
  </div>
</section>


<!-- SARANA / PRASARANA SECTION (Modern Responsive) -->
<section id="fasilitas" class="py-20 bg-gradient-to-b from-white to-[#F7F8FC]">
  <div class="container mx-auto px-6 text-center">
    <!-- Judul -->
    <h2 class="text-3xl md:text-4xl font-extrabold text-[#2F3A8C] mb-4">
      Sarana & <span class="text-[#FF6A3D]">Prasarana</span>
    </h2>
    <p class="text-gray-600 max-w-3xl mx-auto mb-12 leading-relaxed">
      Dinas Kepemudaan dan Olahraga Kabupaten Kutai Timur terus mengembangkan berbagai sarana olahraga di seluruh kecamatan 
      untuk mendukung kegiatan dan pembinaan atlet.
    </p>

    <!-- Grid Item -->
    <?php if (!empty($sarana)): ?>
      <div class="flex flex-wrap justify-center gap-8">
        <?php foreach ($sarana as $item): ?>
          <div class="group bg-white border border-gray-100 rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 overflow-hidden relative w-full sm:w-[30%] max-w-sm">
            
            <!-- Gambar -->
            <?php
              $gambarSarana = !empty($item['gambar']) && file_exists(FCPATH . 'uploads/sarana/' . $item['gambar'])
                  ? base_url('uploads/sarana/' . $item['gambar'])
                  : base_url('image/dispora-color.png');
              ?>

              <div class="relative w-full h-52 overflow-hidden bg-white flex items-center justify-center">
                <img 
                  src="<?= $gambarSarana ?>" 
                  loading="lazy"
                  alt="<?= esc($item['nama_fasilitas']) ?>" 
                  class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500 ease-in-out"
                >
                <!-- Overlay gradasi di bawah -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-80"></div>
              </div>

            <!-- Konten -->
            <div class="p-5 text-left">
              <h3 class="text-lg font-semibold text-[#2F3A8C] mb-1 group-hover:text-[#FF6A3D] transition-colors">
                <?= esc($item['nama_fasilitas']) ?>
              </h3>
              <p class="text-sm text-gray-600 mb-3 italic">
                <?= esc($item['tipe_fasilitas']) ?>
              </p>
              <p class="text-xs text-gray-500 flex items-center gap-1">
                <i class="fa-solid fa-location-dot text-[#FFA94D]"></i>
                <?= esc($item['lokasi']) ?>
              </p>
            </div>

            <!-- Efek dekoratif di bawah -->
            <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-[#2F3A8C] via-[#FFA94D] to-[#FF6A3D] "></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="text-gray-500">Belum ada data sarana atau prasarana yang tersedia.</p>
    <?php endif; ?>
  </div>
  <p class="sr-only">
    Melalui SIOLGA Kutim, masyarakat dapat melihat data atlet,
    prestasi olahraga, dan fasilitas olahraga Kutai Timur.
  </p>
</section>



<!-- SARANA / FASILITAS SECTION -->
<!-- <section id="fasilitas" class="py-20 bg-white">
  <div class="container mx-auto px-6 text-center">
    <h2 class="text-3xl font-bold text-[#2F3A8C] mb-10">Sarana & <span class="gradient-text">Prasarana</span></h2>
    <p class="text-gray-700 max-w-3xl mx-auto mb-8">
      Dinas Pemuda dan Olahraga Kutai Timur terus mengembangkan berbagai sarana olahraga di seluruh kecamatan untuk mendukung kegiatan dan pembinaan atlet.
    </p>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
      <div class="bg-[#FFA94D] text-white p-6 rounded-2xl shadow-lg">
        <i class="fa-solid fa-dumbbell text-3xl mb-3"></i>
        <p>GOR</p>
      </div>
      <div class="bg-[#FF6A3D] text-white p-6 rounded-2xl shadow-lg">
        <i class="fa-solid fa-futbol text-3xl mb-3"></i>
        <p>Lapangan Sepak Bola</p>
      </div>
      <div class="bg-[#2F3A8C] text-white p-6 rounded-2xl shadow-lg">
        <i class="fa-solid fa-person-swimming text-3xl mb-3"></i>
        <p>Kolam Renang</p>
      </div>
      <div class="bg-[#FF6A3D] text-white p-6 rounded-2xl shadow-lg">
        <i class="fa-solid fa-basketball text-3xl mb-3"></i>
        <p>Lapangan Basket</p>
      </div>
    </div>
  </div>
</section> -->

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
      <a id="login-btn-desktop" href="<?= base_url('/login') ?>"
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




<!-- loading screen -->
<script>
  // Gunakan DOMContentLoaded agar loader hilang tanpa menunggu gambar selesai download
  document.addEventListener("DOMContentLoaded", function() {
    const loader = document.getElementById("loading-screen");
    
    // Beri jeda sedikit agar transisi halus
    setTimeout(() => {
      if (loader && !loader.classList.contains("fade-out")) {
        loader.classList.add("fade-out");
        setTimeout(() => loader.style.display = "none", 800);
      }
    }, 500); 
  });

  // Safety Timeout: Jika dalam 5 detik halaman belum siap, paksa tutup loader
  setTimeout(() => {
    const loader = document.getElementById("loading-screen");
    if (loader && !loader.classList.contains("fade-out")) {
      loader.classList.add("fade-out");
      setTimeout(() => loader.style.display = "none", 800);
    }
  }, 5000);
</script>


<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init({ duration: 800, once: true });</script>



<script>
document.addEventListener("DOMContentLoaded", () => {
  const thumbnails = document.querySelectorAll(".thumbnail");
  const fotoUtama = document.getElementById("fotoUtama");
  const quoteBox = document.getElementById("quoteBox");
  const quoteNama = document.getElementById("quoteNama");

  thumbnails.forEach(thumbnail => {
    thumbnail.addEventListener("click", () => {
      const img = thumbnail.getAttribute("data-img");
      const nama = thumbnail.getAttribute("data-nama");
      const quote = thumbnail.getAttribute("data-quote");

      // Animasi transisi halus
      fotoUtama.classList.add("opacity-0", "scale-95");
      quoteBox.classList.add("opacity-0", "translate-y-2");

      setTimeout(() => {
        fotoUtama.src = img;
        quoteBox.querySelector("p").innerText = quote;
        quoteNama.innerText = nama;

        fotoUtama.classList.remove("opacity-0", "scale-95");
        quoteBox.classList.remove("opacity-0", "translate-y-2");
      }, 300);

      // Highlight aktif
      thumbnails.forEach(t => t.classList.remove("ring-[#FFA94D]"));
      thumbnail.classList.add("ring-[#FFA94D]");
    });
  });
});
</script>


<script>
  document.querySelectorAll('.counter').forEach(counter => {
    const target = +counter.getAttribute('data-target');
  let count = 0;
  const update = () => {
    const inc = target / 50;
    count += inc;
    if (count < target) {
      counter.innerText = Math.ceil(count);
      requestAnimationFrame(update);
    } else {
      counter.innerText = target;
    }
  };
  update();
});



</script>
</body>
</html>
