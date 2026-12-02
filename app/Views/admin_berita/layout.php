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
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"> -->

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Animate On Scroll -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
        
    <!-- Include SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
                                <a href="<?= site_url('/Main/index') ?>">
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
                            <a href="<?= site_url('/admin-berita') ?>" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?= isActive('/admin-berita/daftar') ?>">
                            <a href="<?= site_url('/admin-berita/daftar') ?>" class='sidebar-link'>
                                <i class="bi bi-newspaper"></i>
                                <span>Kelola Berita</span>
                            </a>
                        </li>

                        <!-- <li class="sidebar-item has-sub  ?>">
                            <a href="#" class="sidebar-link">
                                <i class="bi bi-hdd-fill"></i>
                                <span>Kelola Berita</span>
                            </a>
                            <ul class="submenu">
                                <li class="submenu-item ?>">
                                    <a href="<?= site_url('admin_berita/daftar') ?>">Daftar Berita</a>
                                </li>
                                <li class="submenu-item  ?>">
                                    <a href="<?= site_url('admin_berita/tambah') ?>">Tambah Berita</a>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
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
