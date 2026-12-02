<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPP - TI</title>
    <link rel="shortcut icon" href="<?= base_url() ?>image/dispora-color.png" type="image/x-icon">
    <link rel="stylesheet" href="<?= base_url() ?>assets/compiled/css/app.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/compiled/css/app-dark.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/compiled/css/iconly.css">
    <!-- Include SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>


    <style>    
        .sidebar-wrapper .submenu-item.active > a {
            background: transparent !important;
            box-shadow: none !important;
        }

        .sidebar-wrapper .submenu-item.active > a span,
        .sidebar-wrapper .submenu-item.active > a {
            color: #FF6A3D !important; 
            font-weight: 600 !important;
        }

        .sidebar-wrapper .submenu-item.active > a::before {
            background: transparent !important;
        }

        .sidebar-wrapper .submenu-item.active {
            border-left: none !important;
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
                <?php 
                // Helper function to check if the current URL matches the given URL
                function isActive($uri) {
                    $currentPath = uri_string();
                    $uriPath = strtolower(trim($uri, '/'));
                    $currentPath = strtolower($currentPath);

                    return strpos($currentPath, $uriPath) !== false ? 'active' : '';
                }

                function isSubmenuActive($uris) {
                    $currentUri = uri_string();
                    $currentPath = parse_url($currentUri, PHP_URL_PATH);
                    $currentPath = strtolower($currentPath); // Normalize path to lower case

                    foreach ($uris as $uri) {
                        if (strpos($currentPath, strtolower($uri)) === 0) {
                            return 'active';
                        }
                    }
                    return '';
                }
                ?>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu</li>

                        <li class="sidebar-item <?= uri_string() == '' ? 'active' : '' ?>">
                            <a href="<?= site_url('superadmin/dashboard') ?>" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?= isActive('/superadmin/users') ?>">
                            <a href="<?= site_url('/superadmin/users') ?>" class='sidebar-link'>
                                <i class="bi bi-person-gear"></i>
                                <span>Kelola Users</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?= isActive('/superadmin/atlet') ?>">
                            <a href="<?= site_url('/superadmin/atlet') ?>" class='sidebar-link'>
                                <i class="bi bi-person-bounding-box"></i>
                                <span>Atlet</span>
                            </a>
                        </li>

                        <li class="sidebar-item has-sub <?= isSubmenuActive([
                            'superadmin/tenaga-olahraga/pelatih',
                            'superadmin/tenaga-olahraga/asisten-pelatih',
                            'superadmin/tenaga-olahraga/wasit-juri',
                            'superadmin/tenaga-olahraga/fisioterapis',
                            'superadmin/tenaga-olahraga/pemandu-bakat',
                        ]) ?>">                        
                            <a href="#" class="sidebar-link">
                                <i class="bi bi-briefcase-fill"></i>
                                <span>Tenaga Olahraga</span>
                            </a>
                            <ul class="submenu">
                                <li class="submenu-item <?= isActive('/superadmin/tenaga-olahraga/pelatih') ?>">
                                    <a href="<?= site_url('superadmin/tenaga-olahraga/pelatih') ?>">Pelatih</a>
                                </li>
                                <li class="submenu-item <?= isActive('/superadmin/tenaga-olahraga/asisten-pelatih') ?>">
                                    <a href="<?= site_url('superadmin/tenaga-olahraga/asisten-pelatih') ?>">Asisten Pelatih</a>
                                </li>
                                <li class="submenu-item <?= isActive('/superadmin/tenaga-olahraga/wasit-juri') ?>">
                                    <a href="<?= site_url('superadmin/tenaga-olahraga/wasit-juri') ?>">Wasit / Juri</a>
                                </li>
                                <li class="submenu-item <?= isActive('/superadmin/tenaga-olahraga/fisioterapis') ?>">
                                    <a href="<?= site_url('superadmin/tenaga-olahraga/fisioterapis') ?>">Fisioterapis</a>
                                </li>
                                <li class="submenu-item <?= isActive('/superadmin/tenaga-olahraga/pemandu-bakat') ?>">
                                    <a href="<?= site_url('superadmin/tenaga-olahraga/pemandu-bakat') ?>">Pemandu Bakat</a>
                                </li>
                            </ul>
                        </li>


                        <li class="sidebar-item <?= isActive('/superadmin/prestasi') ?>">
                            <a href="<?= site_url('/superadmin/prestasi') ?>" class='sidebar-link'>
                                <i class="bi bi-trophy-fill"></i>
                                <span>Prestasi</span>
                            </a>
                        </li>
                        
                        <li class="sidebar-item <?= isActive('/superadmin/club') ?>">
                            <a href="<?= site_url('/superadmin/club') ?>" class='sidebar-link'>
                                <i class="bi bi-people-fill"></i>
                                <span>Club</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?= isActive('/superadmin/sarana-prasarana') ?>">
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
            <div class="page-content">
                <section class="row">    
                    <?= $this->renderSection('konten'); ?>                
                </section> 
            </div>
        </div>
    </div>
    <script src="<?= base_url() ?>assets/compiled/js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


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
