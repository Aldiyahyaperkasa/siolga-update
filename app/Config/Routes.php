<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


$routes->set404Override('App\Controllers\Errors::notFound');
$routes->get('sitemap.xml', 'Sitemap::index');
$routes->get('home/clear-cache', 'Home::clearCache');


// $routes->get('/', 'Admin\AdminController::index');
$routes->get('/', 'Home::index');

$routes->get('pencarian-data', 'PencarianData::index');
$routes->get('berita', 'Home::berita');
$routes->get('berita/detail/(:num)', 'Home::detail/$1');

// login
$routes->get('/login', 'LoginController::index');
$routes->post('/login/auth', 'LoginController::auth');
$routes->get('/logout', 'LoginController::logout');

// filter role admin
$routes->group('admin', ['filter' => 'role:admin'], function($routes) {

    $routes->get('dashboard', 'Admin\AdminController::index');

    //Admin - Users
    $routes->get('users', 'Admin\UsersController::index');
    $routes->get('users/create', 'Admin\UsersController::create');
    $routes->post('users/store', 'Admin\UsersController::store');
    $routes->get('users/edit/(:num)', 'Admin\UsersController::edit/$1');
    $routes->post('users/update/(:num)', 'Admin\UsersController::update/$1');    
    $routes->get('users/delete/(:num)', 'Admin\UsersController::delete/$1');
    

    // Admin - Atlet
    $routes->get('atlet', 'Admin\AtletController::index');
    $routes->get('atlet/create', 'Admin\AtletController::create');
    $routes->post('atlet/store', 'Admin\AtletController::store');
    $routes->get('atlet/edit/(:num)', 'Admin\AtletController::edit/$1');
    $routes->post('atlet/update/(:num)', 'Admin\AtletController::update/$1');
    $routes->get('atlet/delete/(:num)', 'Admin\AtletController::delete/$1');
    

// Admin - Tenaga Olahraga
// $routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function($routes){
//     $routes->get('tenaga-olahraga', 'TenagaOlahragaController::index');
//     $routes->get('tenaga-olahraga/create', 'TenagaOlahragaController::create');
//     $routes->post('tenaga-olahraga/store', 'TenagaOlahragaController::store');
//     $routes->get('tenaga-olahraga/edit/(:num)', 'TenagaOlahragaController::edit/$1');
//     $routes->post('tenaga-olahraga/update/(:num)', 'TenagaOlahragaController::update/$1');
//     $routes->get('tenaga-olahraga/delete/(:num)', 'TenagaOlahragaController::delete/$1');
// });


// $routes->group('admin', ['namespace' => 'App\Controllers\Admin'], function($routes){

//     // Tenaga Olahraga - Pelatih
//     $routes->get('tenaga-olahraga/pelatih', 'TenagaOlahragaController::pelatih');
//     $routes->get('tenaga-olahraga/pelatih/create', 'TenagaOlahragaController::createPelatih');
//     $routes->post('tenaga-olahraga/pelatih/store', 'TenagaOlahragaController::storePelatih');
//     // Edit & Update Pelatih
//     $routes->get('tenaga-olahraga/pelatih/edit/(:num)', 'TenagaOlahragaController::editPelatih/$1');
//     $routes->post('tenaga-olahraga/pelatih/update/(:num)', 'TenagaOlahragaController::updatePelatih/$1');

    
//     // Tenaga Olahraga - Asisten Pelatih
    // $routes->get('tenaga-olahraga/asisten-pelatih', 'TenagaOlahragaController::asistenPelatih');
    // $routes->get('tenaga-olahraga/asisten-pelatih/create', 'TenagaOlahragaController::createAsistenPelatih');
    // $routes->post('tenaga-olahraga/asisten-pelatih/store', 'TenagaOlahragaController::storeAsistenPelatih');
    // Edit & Update Asisten Pelatih
    // $routes->get('tenaga-olahraga/asisten-pelatih/edit/(:num)', 'TenagaOlahragaController::editAsistenPelatih/$1');
    // $routes->post('tenaga-olahraga/asisten-pelatih/update/(:num)', 'TenagaOlahragaController::updateAsistenPelatih/$1');


//     // Tenaga Olahraga - Wasit/Juri
//     $routes->get('tenaga-olahraga/wasit-juri', 'TenagaOlahragaController::wasitJuri');
//     $routes->get('tenaga-olahraga/wasit-juri/create', 'TenagaOlahragaController::createWasitJuri');
//     $routes->post('tenaga-olahraga/wasit-juri/store', 'TenagaOlahragaController::storeWasitJuri');
//     // Edit & Update Wasit/Juri
//     $routes->get('tenaga-olahraga/wasit-juri/edit/(:num)', 'TenagaOlahragaController::editWasitJuri/$1');
//     $routes->post('tenaga-olahraga/wasit-juri/update/(:num)', 'TenagaOlahragaController::updateWasitJuri/$1');

    
//     // Fisioterapis
//     $routes->get('tenaga-olahraga/fisioterapis', 'TenagaOlahragaController::fisioterapis');
//     $routes->get('tenaga-olahraga/fisioterapis/create', 'TenagaOlahragaController::createFisioterapis');
//     $routes->post('tenaga-olahraga/fisioterapis/store', 'TenagaOlahragaController::storeFisioterapis');
//     // Edit & Update Fisioterapis
//     $routes->get('tenaga-olahraga/fisioterapis/edit/(:num)', 'TenagaOlahragaController::editFisioterapis/$1');
//     $routes->post('tenaga-olahraga/fisioterapis/update/(:num)', 'TenagaOlahragaController::updateFisioterapis/$1');    


//     // Tenaga Olahraga - Pemandu Bakat
//     $routes->get('tenaga-olahraga/pemandu-bakat', 'TenagaOlahragaController::pemanduBakat');
//     $routes->get('tenaga-olahraga/pemandu-bakat/create', 'TenagaOlahragaController::createPemanduBakat');
//     $routes->post('tenaga-olahraga/pemandu-bakat/store', 'TenagaOlahragaController::storePemanduBakat');
//     // Edit & Update Pemandu Bakat
//     $routes->get('tenaga-olahraga/pemandu-bakat/edit/(:num)', 'TenagaOlahragaController::editPemanduBakat/$1');
//     $routes->post('tenaga-olahraga/pemandu-bakat/update/(:num)', 'TenagaOlahragaController::updatePemanduBakat/$1');
// });

    // Admin - Tenaga Olahraga
    $routes->group('tenaga-olahraga', ['namespace' => 'App\Controllers\Admin\TenagaOlahraga'], function($routes) {
        // Pelatih
        $routes->get('pelatih', 'PelatihController::index');
        $routes->get('pelatih/create', 'PelatihController::create');
        $routes->post('pelatih/store', 'PelatihController::store');
        $routes->get('pelatih/edit/(:num)', 'PelatihController::edit/$1');
        $routes->post('pelatih/update/(:num)', 'PelatihController::update/$1');
        $routes->get('pelatih/delete/(:num)', 'PelatihController::delete/$1');


        // Asisten Pelatih
        $routes->get('asisten-pelatih', 'AsistenPelatihController::index');
        $routes->get('asisten-pelatih/create', 'AsistenPelatihController::create');
        $routes->post('asisten-pelatih/store', 'AsistenPelatihController::store');
        $routes->get('asisten-pelatih/edit/(:num)', 'AsistenPelatihController::edit/$1');
        $routes->post('asisten-pelatih/update/(:num)', 'AsistenPelatihController::update/$1');
        $routes->get('asisten-pelatih/delete/(:num)', 'AsistenPelatihController::delete/$1');


        // Wasit Juri
        $routes->get('wasit-juri', 'WasitJuriController::index');
        $routes->get('wasit-juri/create', 'WasitJuriController::create');
        $routes->post('wasit-juri/store', 'WasitJuriController::store');
        $routes->get('wasit-juri/edit/(:num)', 'WasitJuriController::edit/$1');
        $routes->post('wasit-juri/update/(:num)', 'WasitJuriController::update/$1');
        $routes->get('wasit-juri/delete/(:num)', 'WasitJuriController::delete/$1');

        // Fisioterapis
        $routes->get('fisioterapis', 'FisioterapisController::index');
        $routes->get('fisioterapis/create', 'FisioterapisController::create');
        $routes->post('fisioterapis/store', 'FisioterapisController::store');
        $routes->get('fisioterapis/edit/(:num)', 'FisioterapisController::edit/$1');
        $routes->post('fisioterapis/update/(:num)', 'FisioterapisController::update/$1');
        $routes->get('fisioterapis/delete/(:num)', 'FisioterapisController::delete/$1');

        // Pemandu Bakat
        $routes->get('pemandu-bakat', 'PemanduBakatController::index');
        $routes->get('pemandu-bakat/create', 'PemanduBakatController::create');
        $routes->post('pemandu-bakat/store', 'PemanduBakatController::store');
        $routes->get('pemandu-bakat/edit/(:num)', 'PemanduBakatController::edit/$1');
        $routes->post('pemandu-bakat/update/(:num)', 'PemanduBakatController::update/$1');
        $routes->get('pemandu-bakat/delete/(:num)', 'PemanduBakatController::delete/$1');

    });



    // Admin - Prestasi
        $routes->get('prestasi', 'Admin\PrestasiController::index');
        $routes->get('prestasi/create', 'Admin\PrestasiController::create');
        $routes->post('prestasi/store', 'Admin\PrestasiController::store');
        $routes->get('prestasi/edit/(:num)', 'Admin\PrestasiController::edit/$1');
        $routes->post('prestasi/update/(:num)', 'Admin\PrestasiController::update/$1');
        $routes->get('prestasi/delete/(:num)', 'Admin\PrestasiController::delete/$1');

    // Admin - Club
        $routes->get('club', 'Admin\ClubController::index');
        $routes->get('club/create', 'Admin\ClubController::create');
        $routes->post('club/store', 'Admin\ClubController::store');
        $routes->get('club/edit/(:num)', 'Admin\ClubController::edit/$1');
        $routes->post('club/update/(:num)', 'Admin\ClubController::update/$1');
        $routes->get('club/delete/(:num)', 'Admin\ClubController::delete/$1');

    // Admin - Sarana Prasarana
        $routes->get('sarana-prasarana', 'Admin\SaranaPrasaranaController::index');
        $routes->get('sarana-prasarana/create', 'Admin\SaranaPrasaranaController::create');
        $routes->post('sarana-prasarana/store', 'Admin\SaranaPrasaranaController::store');
        $routes->get('sarana-prasarana/edit/(:num)', 'Admin\SaranaPrasaranaController::edit/$1');
        $routes->post('sarana-prasarana/update/(:num)', 'Admin\SaranaPrasaranaController::update/$1');
        $routes->get('sarana-prasarana/delete/(:num)', 'Admin\SaranaPrasaranaController::delete/$1');
});
// akhir filter role admin


// admin cabor 
// $routes->get('/admin-cabor/dashboard-cabor', 'AdminCabor\DashboardController::index');
// Admin Cabor dan atlet
$routes->group('admin-cabor', ['filter' => 'role:admin_cabor'], function($routes) {
    $routes->get('dashboard-cabor', 'AdminCabor\DashboardController::index');
    $routes->get('atlet', 'AdminCabor\AtletController::index');
    $routes->get('atlet/create', 'AdminCabor\AtletController::create');
    $routes->post('atlet/store', 'AdminCabor\AtletController::store');
    $routes->get('atlet/edit/(:num)', 'AdminCabor\AtletController::edit/$1');
    $routes->post('atlet/update/(:num)', 'AdminCabor\AtletController::update/$1');
    $routes->get('atlet/delete/(:num)', 'AdminCabor\AtletController::delete/$1');
});


// admin cabor - pelatih
$routes->group('admin-cabor/tenaga-olahraga', ['filter' => 'role:admin_cabor'], function($routes) {
    $routes->get('pelatih', 'AdminCabor\TenagaOlahraga\PelatihController::index');
    $routes->get('pelatih/create', 'AdminCabor\TenagaOlahraga\PelatihController::create');
    $routes->post('pelatih/store', 'AdminCabor\TenagaOlahraga\PelatihController::store');
    $routes->get('pelatih/edit/(:num)', 'AdminCabor\TenagaOlahraga\PelatihController::edit/$1');
    $routes->post('pelatih/update/(:num)', 'AdminCabor\TenagaOlahraga\PelatihController::update/$1');
    $routes->get('pelatih/delete/(:num)', 'AdminCabor\TenagaOlahraga\PelatihController::delete/$1');
});

// admin cabor - asisten pelatih
$routes->group('admin-cabor/tenaga-olahraga', ['filter' => 'role:admin_cabor'], function($routes) {
    $routes->get('asisten-pelatih', 'AdminCabor\TenagaOlahraga\AsistenPelatihController::index');
    $routes->get('asisten-pelatih/create', 'AdminCabor\TenagaOlahraga\AsistenPelatihController::create');
    $routes->post('asisten-pelatih/save', 'AdminCabor\TenagaOlahraga\AsistenPelatihController::save');
    $routes->get('asisten-pelatih/edit/(:num)', 'AdminCabor\TenagaOlahraga\AsistenPelatihController::edit/$1');
    $routes->post('asisten-pelatih/update/(:num)', 'AdminCabor\TenagaOlahraga\AsistenPelatihController::update/$1');
    $routes->get('asisten-pelatih/delete/(:num)', 'AdminCabor\TenagaOlahraga\AsistenPelatihController::delete/$1');
});

// admin cabor - wasit juri
$routes->group('admin-cabor/tenaga-olahraga', ['filter' => 'role:admin_cabor'], function($routes) {
    $routes->get('wasit-juri', 'AdminCabor\TenagaOlahraga\WasitJuriController::index');
    $routes->get('wasit-juri/create', 'AdminCabor\TenagaOlahraga\WasitJuriController::create');
    $routes->post('wasit-juri/save', 'AdminCabor\TenagaOlahraga\WasitJuriController::save');
    $routes->get('wasit-juri/edit/(:num)', 'AdminCabor\TenagaOlahraga\WasitJuriController::edit/$1');
    $routes->post('wasit-juri/update/(:num)', 'AdminCabor\TenagaOlahraga\WasitJuriController::update/$1');
    $routes->get('wasit-juri/delete/(:num)', 'AdminCabor\TenagaOlahraga\WasitJuriController::delete/$1');
});

// admin cabor - fisioterapis
$routes->group('admin-cabor/tenaga-olahraga', ['filter' => 'role:admin_cabor'], function($routes) {
    $routes->get('fisioterapis', 'AdminCabor\TenagaOlahraga\FisioterapisController::index');
    $routes->get('fisioterapis/create', 'AdminCabor\TenagaOlahraga\FisioterapisController::create');
    $routes->post('fisioterapis/save', 'AdminCabor\TenagaOlahraga\FisioterapisController::save');
    $routes->get('fisioterapis/edit/(:num)', 'AdminCabor\TenagaOlahraga\FisioterapisController::edit/$1');
    $routes->post('fisioterapis/update/(:num)', 'AdminCabor\TenagaOlahraga\FisioterapisController::update/$1');
    $routes->get('fisioterapis/delete/(:num)', 'AdminCabor\TenagaOlahraga\FisioterapisController::delete/$1');
});


// admin cabor - pemandu bakat
$routes->group('admin-cabor/tenaga-olahraga', ['filter' => 'role:admin_cabor'], function($routes) {
    $routes->get('pemandu-bakat', 'AdminCabor\TenagaOlahraga\PemanduBakatController::index');
    $routes->get('pemandu-bakat/create', 'AdminCabor\TenagaOlahraga\PemanduBakatController::create');
    $routes->post('pemandu-bakat/save', 'AdminCabor\TenagaOlahraga\PemanduBakatController::save');
    $routes->get('pemandu-bakat/edit/(:num)', 'AdminCabor\TenagaOlahraga\PemanduBakatController::edit/$1');
    $routes->post('pemandu-bakat/update/(:num)', 'AdminCabor\TenagaOlahraga\PemanduBakatController::update/$1');
    $routes->post('pemandu-bakat/delete/(:num)', 'AdminCabor\TenagaOlahraga\PemanduBakatController::delete/$1');
});


// admin cabor - prestasi
$routes->group('admin-cabor', [
    'namespace' => 'App\Controllers\AdminCabor',
    'filter'    => 'role:admin_cabor'
], function($routes) {

    // Prestasi
    $routes->get('prestasi', 'PrestasiController::index');
    $routes->get('prestasi/create', 'PrestasiController::create');
    $routes->post('prestasi/store', 'PrestasiController::store');
    $routes->get('prestasi/edit/(:num)', 'PrestasiController::edit/$1');
    $routes->post('prestasi/update/(:num)', 'PrestasiController::update/$1');
    $routes->get('prestasi/delete/(:num)', 'PrestasiController::delete/$1');
});

// admin cabor - club
$routes->group('admin-cabor', [
    'namespace' => 'App\Controllers\AdminCabor',
    'filter'    => 'role:admin_cabor'
], function($routes) {

    // Club
    $routes->get('club', 'ClubController::index');
    $routes->get('club/create', 'ClubController::create');
    $routes->post('club/store', 'ClubController::store');
    $routes->get('club/edit/(:num)', 'ClubController::edit/$1');
    $routes->post('club/update/(:num)', 'ClubController::update/$1');
    $routes->get('club/delete/(:num)', 'ClubController::delete/$1');
});


// Admin Berita
$routes->group('admin-berita', [
    'namespace' => 'App\Controllers\AdminBerita',
    'filter'    => 'role:admin_berita'
], function($routes) {
    $routes->get('/', 'DashboardController::index');
    $routes->get('daftar', 'DashboardController::daftar');
    $routes->get('tambah', 'DashboardController::tambah');
    $routes->post('simpan', 'DashboardController::simpan');
    $routes->get('detail/(:num)', 'DashboardController::detail/$1');
    $routes->get('edit/(:num)', 'DashboardController::edit/$1');
    $routes->post('update/(:num)', 'DashboardController::update/$1');
    $routes->get('publish/(:num)', 'DashboardController::publish/$1');
    $routes->get('draft/(:num)', 'DashboardController::draft/$1');
    $routes->get('hapus/(:num)', 'DashboardController::hapus/$1');
});



// SUPERADMIN (READ-ONLY)
$routes->group('superadmin', ['filter' => 'auth'], function($routes){

    $routes->get('dashboard', 'Superadmin\DashboardController::index');

    // Superadmin - Users
    $routes->get('users', 'Superadmin\UsersController::index');
    $routes->get('users/create', 'Superadmin\UsersController::create');
    $routes->post('users/store', 'Superadmin\UsersController::store');
    $routes->get('users/edit/(:num)', 'Superadmin\UsersController::edit/$1');
    $routes->post('users/update/(:num)', 'Superadmin\UsersController::update/$1');
    $routes->get('users/delete/(:num)', 'Superadmin\UsersController::delete/$1');

    $routes->get('atlet', 'Superadmin\AtletController::index');
    $routes->get('prestasi', 'Superadmin\PrestasiController::index');
    $routes->get('club', 'Superadmin\ClubController::index');
    $routes->get('sarana-prasarana', 'Superadmin\SaranaPrasaranaController::index');

    // TENAGA OLAHRAGA
    $routes->get('tenaga-olahraga/pelatih', 'Superadmin\TenagaOlahraga\PelatihController::index');
    $routes->get('tenaga-olahraga/asisten-pelatih', 'Superadmin\TenagaOlahraga\AsistenPelatihController::index');
    $routes->get('tenaga-olahraga/wasit-juri', 'Superadmin\TenagaOlahraga\WasitJuriController::index');
    $routes->get('tenaga-olahraga/fisioterapis', 'Superadmin\TenagaOlahraga\FisioterapisController::index');
    $routes->get('tenaga-olahraga/pemandu-bakat', 'Superadmin\TenagaOlahraga\PemanduBakatController::index');
});
