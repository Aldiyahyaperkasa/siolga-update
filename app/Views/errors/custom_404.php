<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>404 | SI-OLGA Dispora Kutai Timur</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            border-radius: 26px;
        }

        .primary {
            color: #2F3A8C;
        }

        .accent {
            color: #FF6A3D;
        }

        .btn-si-olga {
            background: linear-gradient(
                135deg,
                #2F3A8C,
                #3E4ECC,
                #FF6A3D
            );
            background-size: 200% 200%;
            background-position: right center;
            color: #ffffff;
            transition:
                background-position .55s ease,
                transform .25s ease,
                box-shadow .25s ease;
        }

        .btn-si-olga:hover {
            background-position: left center;
            transform: translateY(-1px);
            box-shadow: 0 12px 28px rgba(47, 58, 140, 0.35);
        }

        .badge-404 {
            background: linear-gradient(135deg, #2F3A8C, #FF6A3D);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center relative overflow-hidden">

    <div class="absolute inset-0 opacity-35">
        <img src="<?= base_url('image/loading-screen/BGLOADING.jpg') ?>"
             class="w-full h-full object-cover" alt="">
    </div>

    <div class="absolute inset-0 bg-gradient-to-br from-[#FFEAD8]/40 to-[#FFE8D1]/55"></div>

    <div class="relative w-[95%] max-w-lg glass-card p-10 shadow-xl text-center">

        <div class="flex justify-center mb-6">
            <img src="<?= base_url('image/dispora-color.png') ?>"
                 alt="Dispora Kutai Timur" class="w-36">
        </div>

        <div class="inline-block px-5 py-1.5 rounded-full badge-404 text-white text-sm font-semibold mb-4">
            404
        </div>

        <h2 class="text-3xl font-extrabold primary mb-6">
            Halaman <span class="">Tidak Ditemukan</span>
        </h2>

        <p class="text-gray-700 leading-relaxed mb-9 text-[15px]">
            Halaman yang Anda tuju tidak tersedia atau alamatnya tidak sesuai.<br>
            Silakan kembali ke halaman utama untuk melanjutkan penggunaan sistem.
        </p>

        <a href="<?= base_url('/') ?>"
           class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl
                    text-white font-semibold tracking-wide btn-si-olga">
            Kembali ke Beranda
        </a>

        <div class="mt-10 text-sm text-gray-500">
            © <?= date('Y') ?>
            <span class="font-semibold primary">SI-OLGA</span>
            Dispora Kutai Timur
        </div>
    </div>

</body>
</html>
