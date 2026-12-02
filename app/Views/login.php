<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login | SI-OLGA Dispora Kutim</title>

  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="<?= base_url('image/dispora-color.png') ?>" type="image/png">
  
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">


  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a2e0e6cfd9.js" crossorigin="anonymous"></script>
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <link
    href="https://fonts.googleapis.com/css2?family=Josefin+Sans:wght@300;400;500;600;700&display=swap"
    rel="stylesheet"
  />

  <style>
    body {
      font-family: 'Montserrat', sans-serif;
      /* background: linear-gradient(135deg, #FFF1E0 0%, #FFEAD8 100%); */
    }

    .glass-card {
      background: rgba(255,255,255,0.22);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-radius: 20px;
      border: 1px solid rgba(255,255,255,0.4);
    }

    .input-box {
      border: 1px solid #dcdcdc;
      transition: .3s;
    }

    .input-box:focus {
      border-color: #2F3A8C;
      box-shadow: 0 0 5px rgba(47,58,140,0.3);
    }

    .login-btn {
      background: linear-gradient(to right, #2F3A8C, #4353C3);
    }

    .login-btn:hover {
      background: linear-gradient(to right, #4353C3, #2F3A8C);
    }
  </style>
</head>

<body class="min-h-screen flex items-center justify-center relative overflow-hidden">

  <div class="absolute inset-0 opacity-40">
      <img src="<?= base_url('image/loading-screen/BGLOADING.jpg') ?>" 
           class="w-full h-full object-cover" alt="">
  </div>


  <div class="absolute inset-0 bg-gradient-to-br from-[#FFEAD8]/20 to-[#FFE8D1]/30"></div>

  <div class="border-1 border-indigo-500/100 relative w-[95%] max-w-md glass-card p-8 shadow-xl bg-gradient-to-br from-[#FFEAD8]/70 to-[#FFE8D1]/80">
      <a href="<?= base_url('/') ?>" 
        class="absolute top-4 left-4 flex items-center gap-2 text-sm font-semibold 
                text-[#2F3A8C] bg-white/60 backdrop-blur-md 
                px-3 py-1.5 rounded-full shadow-sm 
                hover:bg-white/80 hover:shadow-md transition">

        <i class="bi bi-arrow-left"></i>
        <span class="hidden sm:inline">Kembali</span>
      </a>

      <!-- LOGO -->
      <div class="flex justify-center mt-6 mb-6">
          <img src="<?= base_url('image/dispora-color.png') ?>" 
               alt="Dispora Kutim" class="w-48">
      </div>

      <h2 class="text-center text-2xl font-extrabold text-[#2F3A8C] tracking-wide mb-6">
        SI-OLGA <span class="text-[#FF6A3D]">Dispora Kutim</span>
      </h2>

      <!-- Flash Error -->
      <?php if (session()->getFlashdata('error')): ?>
        <div class="mb-4 bg-red-100 border border-red-300 text-red-700 px-4 py-2 rounded-lg text-sm">
          <?= session()->getFlashdata('error') ?>
        </div>
      <?php endif; ?>

      <!-- FORM -->
      <form action="<?= base_url('login/auth') ?>" method="post" class="space-y-5">

          <!-- USERNAME -->
          <div>
              <label class="block text-sm font-semibold text-[#2F3A8C] mb-1">Username</label>
              <input type="text" name="username" required
                class="w-full px-4 py-3 rounded-xl input-box focus:outline-none">
          </div>

          <!-- PASSWORD -->
          <div>
              <label class="block text-sm font-semibold text-[#2F3A8C] mb-1">Password</label>
              <input type="password" name="password" required
                class="w-full px-4 py-3 rounded-xl input-box focus:outline-none">
          </div>

          <!-- BUTTON -->
          <button type="submit"
            class="w-full py-3 rounded-xl text-white font-semibold tracking-wide login-btn transition">
            Login
          </button>
      </form>

      <!-- FOOTER -->
      <p class="text-center text-xs mt-6 text-gray-600">
        © <?= date('Y') ?> SI-OLGA Dispora Kutai Timur • Semua Hak Dilindungi
      </p>

  </div>

</body>
</html>
