    <?php

    use CodeIgniter\Router\RouteCollection;

    /**
     * @var RouteCollection $routes
     */

    // ==========================================================
    // 1. RUTE UNTUK PELANGGAN
    // ==========================================================
    $routes->get('/', 'Home::index');
    $routes->get('menu', 'Home::menu');
    $routes->get('checkout', 'Checkout::index');
    $routes->get('checkout/finish', 'Checkout::finish');
    $routes->post('checkout/notification', 'Checkout::notification');

    $routes->post('simpan_pesanan', 'Admin::simpan_pesanan');
    $routes->get('sukses', 'Home::sukses');

    // ==========================================================
    // 2. RUTE LOGIN & LOGOUT
    // ==========================================================
    $routes->get('login', 'Auth::login');
    $routes->post('auth_proses', 'Auth::auth_proses');
    $routes->get('logout', 'Auth::logout');

    // ==========================================================
    // 3. RUTE ADMIN (Area Kasir)
    // ==========================================================
    $routes->group('admin', ['filter' => 'auth'], function ($routes) {

        // Dashboard Utama (Kasir)
        $routes->get('/', 'Admin::index');

        // HALAMAN INVENTORI
        $routes->get('inventori', 'Admin::inventori');
        $routes->post('update_stok', 'Admin::update_stok');

        // PENGELOLAAN MENU
        $routes->post('simpan_menu', 'Admin::simpan_menu');
        $routes->get('hapus_menu/(:num)', 'Admin::hapus_menu/$1');

        // PENGELOLAAN GUDANG
        $routes->post('tambah_bahan', 'Admin::tambah_bahan');
        $routes->get('hapus_bahan/(:num)', 'Admin::hapus_bahan/$1');

        // PENGELOLAAN RESEP
        $routes->post('simpan_resep', 'Admin::simpan_resep');
        $routes->get('hapus_resep/(:num)', 'Admin::hapus_resep/$1');
        $routes->get('get_resep/(:num)', 'Admin::get_resep/$1');

        // KEUANGAN & ORDER
        $routes->post('tambah_pengeluaran', 'Admin::tambah_pengeluaran');
        $routes->get('update_status/(:num)/(:any)', 'Admin::update_status/$1/$2');
        $routes->post('update_status/(:num)/(:any)', 'Admin::update_status/$1/$2');

        // LAPORAN
        $routes->get('print/(:any)', 'Admin::print/$1');
        $routes->get('print_laporan', 'Admin::print_laporan');
    });

    // ==========================================================
    // 4. RUTE OWNER (Pemilik / Bos) - POWERFULL
    // ==========================================================
    $routes->group('owner', ['filter' => 'auth'], function ($routes) {
        
        // Dashboard
        $routes->get('dashboard', 'Owner::dashboard');
        
        // Laporan
        $routes->get('laporanPenjualan', 'Owner::laporanPenjualan');
        $routes->get('laporanLabaRugi', 'Owner::laporanLabaRugi');
        $routes->get('laporanStok', 'Owner::laporanStok');
        
        
        // Manajemen Admin
        $routes->get('users', 'Owner::users');
        $routes->get('createUser', 'Owner::createUser');
        $routes->post('storeUser', 'Owner::storeUser');
        $routes->get('deleteUser/(:num)', 'Owner::deleteUser/$1');
        
        // Log Aktivitas & Pengaturan
        $routes->get('logAktivitas', 'Owner::logAktivitas');
        $routes->get('pengaturan', 'Owner::pengaturan');
        $routes->post('updatePengaturan', 'Owner::updatePengaturan');

        
    });