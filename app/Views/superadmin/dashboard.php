<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dashboard admin - SI Olga Kutim</title>
    <link rel="shortcut icon" href="<?= base_url() ?>image/dispora-color.png" type="image/x-icon">
    <link rel="stylesheet" href="<?= base_url() ?>assets/compiled/css/app.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/compiled/css/app-dark.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/compiled/css/iconly.css">
    <!-- Bootstrap Icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Animate On Scroll -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
        
    <!-- Include SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    /* ---------- Palette Dispora Kutim ---------- */
    :root{
      --dp-blue: #2F3A8C;
      --dp-orange: #FF6B00;
      --muted: #6b7280;
      --card-bg: #ffffff;
      --glass: rgba(255,255,255,0.6);
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, #f6f8fb 0%, #eef2fb 100%);
      color: #0b1220;
    }

    /* main area */
    #main {
      padding: 28px;
    }

.hero {
  background: linear-gradient(90deg, #2F3A8C 0%, #FF6B00 100%);
  color: #fff;
  border-radius: 14px;
  padding: 24px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 20px;
  box-shadow: 0 6px 24px rgba(47,58,140,0.15);
  position: relative;
  overflow: hidden;
}

.hero::before {
  content: "";
  position: absolute;
  inset: 0;
  background: radial-gradient(circle at top left, rgba(255,255,255,0.15), transparent 60%);
  z-index: 0;
}

.hero .left-side {
  display: flex;
  align-items: center;
  gap: 20px;
  flex: 1;
  z-index: 1;
}

.hero .logo-wrap {
  width: 70px;
  height: 70px;
  background: #fff;
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  box-shadow: inset 0 -4px 10px rgba(0,0,0,0.1);
}

.hero .logo-wrap img {
  width: 90%;
  height: auto;
  display: block;
  object-fit: contain;
}

.hero .text-wrap {
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.hero h1 {
  margin: 0;
  font-size: 22px;
  font-weight: 700;
  letter-spacing: 0.3px;
  text-shadow: 0 1px 2px rgba(0,0,0,0.2);
}

.hero p {
  margin: 4px 0 0;
  font-size: 14px;
  opacity: 0.9;
}

.hero .right-side {
  text-align: right;
  z-index: 1;
}

.hero .admin-info {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  font-size: 13px;
  line-height: 1.4;
}

.hero .admin-info span {
  opacity: 0.9;
}

.hero .admin-info strong {
  font-weight: 600;
  font-size: 13.5px;
}

@media (max-width: 768px) {
  .hero {
    flex-direction: column;
    align-items: flex-start;
    text-align: left;
  }

  .hero .right-side {
    align-self: flex-end;
    margin-top: 6px;
  }

  .hero h1 {
    font-size: 18px;
  }

  .hero .logo-wrap {
    width: 60px;
    height: 60px;
  }
}

    /* cards grid */
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(4,1fr);
      gap: 18px;
      margin-top: 18px;
    }
    @media (max-width: 992px) {
      .kpi-grid { grid-template-columns: repeat(2,1fr); }
    }
    @media (max-width: 576px) {
      .kpi-grid { grid-template-columns: 1fr; }
      .hero { flex-direction: column; align-items: flex-start; }
    }

    .card-kpi {
      background: var(--card-bg);
      border-radius: 12px;
      padding: 16px;
      box-shadow: 0 6px 18px rgba(12, 20, 40, 0.06);
      display:flex;
      align-items:center;
      gap:12px;
      transition: transform .18s ease, box-shadow .18s ease;
    }
    .card-kpi:hover { transform: translateY(-6px); box-shadow: 0 12px 26px rgba(12,20,40,0.09); }
    .card-kpi .icon {
      width:56px;height:56px;border-radius:10px;display:flex;align-items:center;justify-content:center;
      font-size:22px;color:white;
    }
    .card-kpi .meta { flex:1 }
    .card-kpi h3 { margin:0; font-size:20px; font-weight:700; }
    .card-kpi small { color:var(--muted); }

    .icon.atlet { background: linear-gradient(135deg,var(--dp-blue), #1b63d6); }
    .icon.tenaga { background: linear-gradient(135deg,#009245, #00a86b); }
    .icon.prestasi { background: linear-gradient(135deg,var(--dp-orange), #ff8a3d); }
    .icon.club { background: linear-gradient(135deg,#4b5563, #111827); }
    .icon.sarana { background: linear-gradient(135deg,#FFA94D, #ff8a3d); }

    /* two-column main area */
    .main-grid {
      display:grid;
      grid-template-columns: 1fr 380px;
      gap: 18px;
      margin-top: 20px;
    }
    @media (max-width: 1100px) { .main-grid { grid-template-columns: 1fr; } }

    .panel {
      background: var(--card-bg);
      border-radius: 12px;
      padding: 18px;
      box-shadow: 0 8px 22px rgba(10,20,40,0.04);
    }

    .panel h5 { margin-bottom:12px; font-weight:700; color:var(--dp-blue); }

    .list-item {
      display:flex; align-items:center; gap:12px; padding:10px; border-radius:10px;
      background: linear-gradient(180deg,#fff, #fbfbff);
      margin-bottom:10px;
      border: 1px solid rgba(15,23,42,0.03);
    }
    .list-item .meta { flex:1 }
    .list-item small { color:var(--muted); }

    /* footer small */
    footer.dashboard-foot {
      text-align:center; color:#7b859a; margin-top:26px; font-size:13px;
    }

    /* table minimal */
    .table-minimal { width:100%; border-collapse:collapse; }
    .table-minimal thead th { text-align:left; font-weight:600; color:var(--muted); padding:8px 6px; font-size:13px; }
    .table-minimal tbody td { padding:10px 6px; border-top:1px solid #f1f3f8; font-size:14px; }

    #chartPrestasi {
        width: 100% !important;
        max-height: 300px !important;
        height: 300px !important;
    }

  </style>   
</head>

<body>
    <script src="<?= base_url() ?>assets/static/js/initTheme.js"></script>
    <div id="app">
        <div id="sidebar">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header position-relative">
                    <div class="d-flex justify-content-center align-items-center">
                        
                        <!-- Bagian atas dari menu sidebar dengan logo dan informasi aplikasi -->
                        <div class="d-flex align-items-center">
                            <div class="logo">
                                <!-- Logo Aplikasi -->
                                <a href="<?= site_url('superadmin/dashboard') ?>">
                                    <img src="<?= base_url() ?>image/dispora-color.png" alt="Logo" style="height: 50px;">
                                </a>
                            </div>
                            <!-- <div class="ms-3"> -->
                                <!-- Nama Aplikasi -->
                                <!-- <h6 class="mb-0 text-primary">SISTEM MANAJEMEN PEMELIHARAAN PERANGKAT IT </h6> -->
                                <!-- <small>Versi 1.0</small> -->
                            <!-- </div> -->
                        </div>

                        <div class="sidebar-toggler x">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>

                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu</li>

                        <li class="sidebar-item active">
                            <a href="<?= site_url('superadmin/dashboard') ?>" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="<?= site_url('superadmin/users') ?>" class='sidebar-link'>
                                <i class="bi bi-person-gear"></i>
                                <span>Kelola Users</span>
                            </a>
                        </li>
                        
                        <li class="sidebar-item">
                            <a href="<?= site_url('/superadmin/atlet') ?>" class='sidebar-link'>
                                <i class="bi bi-person-bounding-box"></i>
                                <span>Atlet</span>
                            </a>
                        </li>

                        <li class="sidebar-item has-sub  ?>">
                            <a href="#" class="sidebar-link">
                                <i class="bi bi-briefcase-fill"></i>
                                <span>Tenaga Olahraga</span>
                            </a>
                            <ul class="submenu">
                                <li class="submenu-item ?>">
                                    <a href="<?= site_url('superadmin/tenaga-olahraga/pelatih') ?>">Pelatih</a>
                                </li>
                                <li class="submenu-item  ?>">
                                    <a href="<?= site_url('superadmin/tenaga-olahraga/asisten-pelatih') ?>">Asisten Pelatih</a>
                                </li>
                                <li class="submenu-item  ?>">
                                    <a href="<?= site_url('superadmin/tenaga-olahraga/wasit-juri') ?>">Wasit / Juri</a>
                                </li>
                                <li class="submenu-item  ?>">
                                    <a href="<?= site_url('superadmin/tenaga-olahraga/fisioterapis') ?>">Fisioterapis</a>
                                </li>
                                <li class="submenu-item  ?>">
                                    <a href="<?= site_url('superadmin/tenaga-olahraga/pemandu-bakat') ?>">Pemandu Bakat</a>
                                </li>
                            </ul>
                        </li>


                        <li class="sidebar-item">
                            <a href="<?= site_url('/superadmin/prestasi') ?>" class='sidebar-link'>
                                <i class="bi bi-trophy-fill"></i>
                                <span>Prestasi</span>
                            </a>
                        </li>
                        
                        <li class="sidebar-item">
                            <a href="<?= site_url('/superadmin/club') ?>" class='sidebar-link'>
                                <i class="bi bi-people-fill"></i>
                                <span>Club</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="<?= site_url('/superadmin/sarana-prasarana') ?>" class='sidebar-link'>
                                <i class="bi bi-building"></i>
                                <span>Sarana Prasarana</span>
                            </a>
                        </li>
                        


                        <!-- <li class="sidebar-item has-sub">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-tools"></i>
                                <span>Pemeliharaan</span>
                            </a>
                            <ul class="submenu">
                                <li class="submenu-item">
                                    <a href="<?= site_url('/JadwalPemeliharaanController/index') ?>">Jadwal Pemeliharaan</a>
                                </li>
                                <li class="submenu-item">
                                    <a href="<?= site_url('/LaporanController/laporan') ?>">Laporan Pemeliharaan</a>
                                </li>
                            </ul>
                        </li> -->

                        <li class="sidebar-item">
                            <a href="#" class='sidebar-link' id="logoutLink">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
            <!-- HERO -->
            <div class="hero" data-aos="fade-down">
                <div class="left-side">
                    <div class="logo-wrap">
                        <img src="<?= base_url('image/dispora-color.png') ?>" alt="Logo Dispora Kutim">
                    </div>
                    <div class="text-wrap">
                        <h1>SI-OLGA — Dashboard Dispora Kutai Timur</h1>
                        <p><?= esc($heroText) ?></p>
                    </div>
                </div>

                <div class="right-side">
                    <div class="admin-info">
                        <span>Hai, Superadmin</span>
                        <strong><?= date('d M Y') ?></strong>
                    </div>
                </div>
            </div>

            <!-- KPI GRID -->
            <div class="kpi-grid" data-aos="fade-up" data-aos-delay="100">

                <div class="card-kpi">
                    <div class="icon atlet"><i class="bi bi-person-fill"></i></div>
                    <div class="meta">
                        <small>Total Atlet</small>
                        <h3><?= number_format($jumlahAtlet ?? 0) ?></h3>
                    </div>
                </div>

                <div class="card-kpi">
                    <div class="icon tenaga"><i class="bi bi-people-fill"></i></div>
                    <div class="meta">
                        <small>Total Tenaga Olahraga</small>
                        <h3><?= number_format($jumlahTenaga ?? 0) ?></h3>
                    </div>
                </div>

                <div class="card-kpi">
                    <div class="icon prestasi"><i class="bi bi-trophy-fill"></i></div>
                    <div class="meta">
                        <small>Total Prestasi</small>
                        <h3><?= number_format($jumlahPrestasi ?? 0) ?></h3>
                    </div>
                </div>

                <div class="card-kpi">
                    <div class="icon club"><i class="bi bi-building"></i></div>
                    <div class="meta">
                        <small>Total Club</small>
                        <h3><?= number_format($jumlahClub ?? 0) ?></h3>
                    </div>
                </div>

                <div class="card-kpi">
                    <div class="icon sarana"><i class="bi bi-grid-3x3-gap-fill"></i></div>
                    <div class="meta">
                        <small>Total Sarana</small>
                        <h3><?= number_format($jumlahSarana ?? 0) ?></h3>
                    </div>
                </div>

            </div>

            <!-- MAIN GRID -->
            <div class="main-grid" data-aos="fade-up" data-aos-delay="200">

                <!-- LEFT -->
                <div>
                    <!-- Grafik -->
                    <div class="panel">
                        <h5><i class="bi bi-graph-up me-2" style="color:var(--dp-orange)"></i> Statistik Prestasi per Tahun</h5>
                        <div style="height:300px;">
                            <canvas id="chartPrestasi"></canvas>
                        </div>
                    </div>

                    <!-- Atlet terbaru -->
                    <div class="panel" style="margin-top:14px;">
                        <h5><i class="bi bi-people me-2" style="color:var(--dp-blue)"></i> Atlet Terbaru (Semua Cabor)</h5>

                        <?php if (!empty($atletTerbaru)): ?>
                        <table class="table-minimal mt-2">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Cabor</th>
                                    <th>Jenjang</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($atletTerbaru as $a): ?>
                                <tr>
                                    <td><?= esc($a['nama_lengkap']) ?></td>
                                    <td><?= esc($a['nama_cabor']) ?></td>
                                    <td><?= esc($a['jenjang'] ?? '-') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <p class="text-muted mb-0">Belum ada atlet baru.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- RIGHT -->
                <div>
                    <!-- Prestasi terbaru -->
                    <div class="panel">
                        <h5><i class="bi bi-award me-2" style="color:#00AEEF"></i> Prestasi Terbaru (Semua Cabor)</h5>

                        <?php if (!empty($prestasiTerbaru)): ?>
                        <?php foreach ($prestasiTerbaru as $p): ?>
                        <div class="list-item">
                            <div style="width:44px;height:44px;border-radius:8px;background:linear-gradient(135deg,var(--dp-blue),var(--dp-orange));display:flex;align-items:center;justify-content:center;color:white;">
                                <i class="bi bi-trophy"></i>
                            </div>
                            <div class="meta">
                                <div style="font-weight:600;"><?= esc(strtoupper(mb_strimwidth($p['deskripsi'], 0, 50, '...'))) ?></div>
                                <small><?= esc($p['level']) ?> • <?= date('d M Y', strtotime($p['created_at'])) ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <p class="text-muted mb-0">Belum ada prestasi terbaru.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <script src="<?= base_url() ?>assets/compiled/js/app.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <!-- <script>
        AOS.init();

        const ctx = document.getElementById('chartPrestasi');
        
        new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($labels); ?>,
            datasets: [{
                label: 'Jumlah Prestasi',
                data: <?= isset($chartData) ? json_encode($chartData) : '[]'; ?>,
                backgroundColor: ['#28a745','#f6c90e','#e63946','#1d3557','#71d18b','#ffdf70','#ff7b7b','#457b9d'],
                borderRadius: 6
            }]
        },
        options: { 
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
        });
    </script> -->

    <script>
    AOS.init({ duration: 800 });

    // Chart prestasi (gradient)
    (function(){
        const canvas = document.getElementById('chartPrestasi');
        if (!canvas) return;

        const ctx = canvas.getContext('2d');
        const labels = <?= json_encode(array_values($labels ?? [])) ?>;
        const data   = <?= json_encode(array_values($chartData ?? [])) ?>;

        // Gradient warna
        const grad = ctx.createLinearGradient(0,0,0,250);
        grad.addColorStop(0, 'rgba(47,58,140,0.9)');   // biru gelap
        grad.addColorStop(1, 'rgba(255,107,0,0.9)');  // orange

        new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
            label: 'Jumlah Prestasi',
            data: data,
            backgroundColor: grad,
            borderRadius: 10,
            maxBarThickness: 40
            }]
        },
        options: {
            plugins: { 
            legend: { display: false } 
            },
            scales: {
            x: { 
                grid: { display: false }
            },
            y: { 
                beginAtZero: true,
                ticks: { 
                stepSize: Math.max(1, Math.ceil((Math.max(...(data.length ? data : [1])))/5))
                }
            }
            },
            maintainAspectRatio: false,
            responsive: true
        }
        });
    })();
    </script>


    <script>
        document.getElementById('logoutLink').addEventListener('click', function(e) {
            e.preventDefault(); // Mencegah aksi default
            Swal.fire({
                title: 'ingin Log-Out?',
                text: "anda akan keluar dari sistem !",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, logout!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to logout URL if confirmed
                    window.location.href = "<?= site_url('/logout') ?>";
                }
            });
        });
    </script>
</body>

</html>
