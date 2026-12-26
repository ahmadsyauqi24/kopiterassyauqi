<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LogActivityModel;
use App\Models\PengaturanModel;

class Owner extends BaseController
{
    protected $userModel;
    protected $logModel;
    protected $pengaturanModel;

    public function __construct()
    {
        if (!session()->get('logged_in')) {
            redirect()->to('/login')->send();
            exit();
        }
        
        if (session()->get('role') != 'owner') {
            redirect()->to('/admin')->send();
            exit();
        }
        
        $this->userModel = new UserModel();
        $this->logModel = new LogActivityModel();
        $this->pengaturanModel = new PengaturanModel();
    }
    
    // ================================================================
    // DASHBOARD OWNER
    // ================================================================
    public function dashboard()
    {
        $db = \Config\Database::connect();
        
        $hariIni = date('Y-m-d');
        $penjualanHariIni = $db->query("SELECT COALESCE(SUM(total), 0) as total FROM t_order WHERE DATE(tanggal) = '$hariIni' AND status_bayar = 'Lunas'")->getRow()->total;
        $pesananHariIni = $db->query("SELECT COUNT(*) as total FROM t_order WHERE DATE(tanggal) = '$hariIni'")->getRow()->total;
        $stokMenipis = $db->query("SELECT COUNT(*) as total FROM m_bahan_baku WHERE stok < stok_min")->getRow()->total;
        $totalAdmin = $this->userModel->where('role', 'admin')->countAllResults();
        
        $grafik = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = date('Y-m-d', strtotime("-$i days"));
            $total = $db->query("SELECT COALESCE(SUM(total), 0) as total FROM t_order WHERE DATE(tanggal) = '$tgl' AND status_bayar = 'Lunas'")->getRow()->total;
            $grafik[] = [
                'tanggal' => date('d/m', strtotime($tgl)),
                'total' => $total
            ];
        }
        
        $data = [
            'title' => 'Dashboard Owner',
            'penjualan_hari_ini' => $penjualanHariIni,
            'pesanan_hari_ini' => $pesananHariIni,
            'stok_menipis' => $stokMenipis,
            'total_admin' => $totalAdmin,
            'grafik' => $grafik
        ];
        
        return view('owner/dashboard', $data);
    }

    // ================================================================
    // LAPORAN PENJUALAN
    // ================================================================
    public function laporanPenjualan()
    {
        $db = \Config\Database::connect();
        
        $filter = $this->request->getGet('filter') ?? 'hari_ini';
        $tanggal_mulai = $this->request->getGet('tanggal_mulai');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');
        
        switch ($filter) {
            case 'minggu_ini':
                $where = "YEARWEEK(tanggal) = YEARWEEK(NOW())";
                break;
            case 'bulan_ini':
                $where = "MONTH(tanggal) = MONTH(NOW()) AND YEAR(tanggal) = YEAR(NOW())";
                break;
            case 'custom':
                $where = "DATE(tanggal) BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'";
                break;
            default:
                $where = "DATE(tanggal) = CURDATE()";
                break;
        }
        
        $pesanan = $db->query("SELECT * FROM t_order WHERE $where AND status_bayar = 'Lunas' ORDER BY tanggal DESC")->getResult();
        $totalPenjualan = $db->query("SELECT COALESCE(SUM(total), 0) as total FROM t_order WHERE $where AND status_bayar = 'Lunas'")->getRow()->total;
        
        $detailMenu = $db->query("
            SELECT m.nama, SUM(od.qty) as total_terjual, SUM(od.harga_satuan * od.qty) as total_nominal
            FROM t_order_detail od
            JOIN m_menu m ON od.menu_id = m.id
            JOIN t_order o ON od.order_id = o.order_id
            WHERE $where AND o.status_bayar = 'Lunas'
            GROUP BY od.menu_id
            ORDER BY total_terjual DESC
        ")->getResult();
        
        $data = [
            'title' => 'Laporan Penjualan',
            'pesanan' => $pesanan,
            'total_penjualan' => $totalPenjualan,
            'detail_menu' => $detailMenu,
            'filter' => $filter,
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_akhir' => $tanggal_akhir
        ];
        return view('owner/laporan_penjualan', $data);
    }

    // ================================================================
    // LAPORAN LABA RUGI (PAKE PAJAK MIDTRANS 2%)
    // ================================================================
    public function laporanLabaRugi()
    {
        $db = \Config\Database::connect();
        
        $filter = $this->request->getGet('filter') ?? 'hari_ini';
        $tanggal_mulai = $this->request->getGet('tanggal_mulai');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');
        
        switch ($filter) {
            case 'minggu_ini':
                $where = "YEARWEEK(tanggal) = YEARWEEK(NOW())";
                $judul_periode = "Minggu Ini";
                break;
            case 'bulan_ini':
                $where = "MONTH(tanggal) = MONTH(NOW()) AND YEAR(tanggal) = YEAR(NOW())";
                $judul_periode = "Bulan Ini";
                break;
            case 'custom':
                $where = "DATE(tanggal) BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'";
                $judul_periode = date('d/m/Y', strtotime($tanggal_mulai)) . " - " . date('d/m/Y', strtotime($tanggal_akhir));
                break;
            default:
                $where = "DATE(tanggal) = CURDATE()";
                $judul_periode = "Hari Ini (" . date('d/m/Y') . ")";
                break;
        }
        
        // PENDAPATAN KOTOR
        $pendapatan = $db->query("SELECT COALESCE(SUM(total), 0) as total FROM t_order WHERE $where AND status_bayar = 'Lunas'")->getRow()->total;
        
        // POTONGAN PAJAK MIDTRANS (2%)
        $potongan_midtrans = $pendapatan * 0.02;
        
        // PENGELUARAN OPERASIONAL
        $pengeluaran = $db->query("SELECT COALESCE(SUM(nominal), 0) as total FROM t_kas WHERE $where AND jenis = 'keluar'")->getRow()->total;
        
        // LABA BERSIH (Pendapatan - Pajak - Pengeluaran)
        $laba_bersih = $pendapatan - $potongan_midtrans - $pengeluaran;
        
        // GRAFIK
        $grafik = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = date('Y-m-d', strtotime("-$i days"));
            $total = $db->query("SELECT COALESCE(SUM(total), 0) as total FROM t_order WHERE DATE(tanggal) = '$tgl' AND status_bayar = 'Lunas'")->getRow()->total;
            $grafik[] = [
                'tanggal' => date('d/m', strtotime($tgl)),
                'total' => $total
            ];
        }
        
        $data = [
            'title' => 'Laporan Laba Rugi',
            'pendapatan' => $pendapatan,
            'potongan_midtrans' => $potongan_midtrans,
            'pengeluaran' => $pengeluaran,
            'laba_bersih' => $laba_bersih,
            'filter' => $filter,
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_akhir' => $tanggal_akhir,
            'judul_periode' => $judul_periode,
            'grafik' => $grafik
        ];
        
        return view('owner/laporan_laba_rugi', $data);
    }

    // ================================================================
    // PRINT LAPORAN LABA RUGI
    // ================================================================
    public function print_laba_rugi()
    {
        $db = \Config\Database::connect();
        
        $filter = $this->request->getGet('filter') ?? 'hari_ini';
        $tanggal_mulai = $this->request->getGet('tanggal_mulai');
        $tanggal_akhir = $this->request->getGet('tanggal_akhir');
        
        switch ($filter) {
            case 'minggu_ini':
                $where = "YEARWEEK(tanggal) = YEARWEEK(NOW())";
                $judul_filter = "Minggu Ini";
                break;
            case 'bulan_ini':
                $where = "MONTH(tanggal) = MONTH(NOW()) AND YEAR(tanggal) = YEAR(NOW())";
                $judul_filter = "Bulan Ini";
                break;
            case 'custom':
                $where = "DATE(tanggal) BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'";
                $judul_filter = date('d/m/Y', strtotime($tanggal_mulai)) . " - " . date('d/m/Y', strtotime($tanggal_akhir));
                break;
            default:
                $where = "DATE(tanggal) = CURDATE()";
                $judul_filter = "Hari Ini (" . date('d/m/Y') . ")";
                break;
        }
        
        $pendapatan = $db->query("SELECT COALESCE(SUM(total), 0) as total FROM t_order WHERE $where AND status_bayar = 'Lunas'")->getRow()->total;
        $potongan_midtrans = $pendapatan * 0.02;
        $pengeluaran = $db->query("SELECT COALESCE(SUM(nominal), 0) as total FROM t_kas WHERE $where AND jenis = 'keluar'")->getRow()->total;
        $laba_bersih = $pendapatan - $potongan_midtrans - $pengeluaran;
        
        $data = [
            'judul_filter' => $judul_filter,
            'pendapatan' => $pendapatan,
            'potongan_midtrans' => $potongan_midtrans,
            'pengeluaran' => $pengeluaran,
            'laba_bersih' => $laba_bersih,
            'tanggal_cetak' => date('d/m/Y H:i:s')
        ];
        
        return view('owner/print_laba_rugi', $data);
    }

    // ================================================================
    // LAPORAN STOK
    // ================================================================
    public function laporanStok()
    {
        $db = \Config\Database::connect();
        
        $filter = $this->request->getGet('filter') ?? 'semua';
        
        if ($filter == 'menipis') {
            $bahan = $db->query("SELECT * FROM m_bahan_baku WHERE stok < stok_min ORDER BY stok ASC")->getResult();
        } else {
            $bahan = $db->query("SELECT * FROM m_bahan_baku ORDER BY nama ASC")->getResult();
        }
        
        $data = [
            'title' => 'Laporan Stok',
            'bahan' => $bahan,
            'filter' => $filter
        ];
        return view('owner/laporan_stok', $data);
    }

    // ================================================================
    // LOG AKTIVITAS
    // ================================================================
    public function logAktivitas()
    {
        $data = [
            'title' => 'Log Aktivitas Admin',
            'logs' => $this->logModel->getLogs(200)
        ];
        return view('owner/log_aktivitas', $data);
    }

    // ================================================================
    // MANAJEMEN ADMIN
    // ================================================================
    public function users()
    {
        $data = [
            'title' => 'Manajemen Admin',
            'users' => $this->userModel->where('role', 'admin')->findAll()
        ];
        return view('owner/users', $data);
    }

    public function createUser()
    {
        return view('owner/user_form', ['title' => 'Tambah Admin']);
    }

    public function storeUser()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $nama_lengkap = $this->request->getPost('nama_lengkap');

        if ($this->userModel->where('username', $username)->first()) {
            return redirect()->back()->with('msg', 'Username sudah digunakan');
        }

        $this->userModel->insert([
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'nama_lengkap' => $nama_lengkap,
            'role' => 'admin'
        ]);
        
        $this->logModel->log('Tambah Admin', "Menambah admin: $username");
        return redirect()->to('/owner/users')->with('msg', 'Admin berhasil ditambahkan');
    }

    public function editUser($id)
    {
        $user = $this->userModel->find($id);
        if (!$user || $user['role'] != 'admin') {
            return redirect()->to('/owner/users')->with('msg', 'User tidak ditemukan');
        }
        
        $data = [
            'title' => 'Edit Admin',
            'user' => $user
        ];
        return view('owner/user_edit', $data);
    }

    public function updateUser($id)
    {
        $nama_lengkap = $this->request->getPost('nama_lengkap');
        $password = $this->request->getPost('password');
        
        $updateData = ['nama_lengkap' => $nama_lengkap];
        if (!empty($password)) {
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        
        $this->userModel->update($id, $updateData);
        $this->logModel->log('Edit Admin', "Mengedit admin ID: $id");
        
        return redirect()->to('/owner/users')->with('msg', 'Admin berhasil diupdate');
    }

    public function deleteUser($id)
    {
        $user = $this->userModel->find($id);
        if ($user && $user['role'] == 'admin') {
            $this->userModel->delete($id);
            $this->logModel->log('Hapus Admin', "Menghapus admin: " . $user['username']);
            return redirect()->back()->with('msg', 'Admin berhasil dihapus');
        }
        return redirect()->back()->with('msg', 'Gagal menghapus admin');
    }

    // ================================================================
    // PENGATURAN TOKO
    // ================================================================
    public function pengaturan()
    {
        $data = [
            'title' => 'Pengaturan Toko',
            'settings' => $this->pengaturanModel->getAll()
        ];
        return view('owner/pengaturan', $data);
    }

    public function updatePengaturan()
    {
        $this->pengaturanModel->saveSetting('nama_toko', $this->request->getPost('nama_toko'));
        $this->pengaturanModel->saveSetting('alamat', $this->request->getPost('alamat'));
        $this->pengaturanModel->saveSetting('telepon', $this->request->getPost('telepon'));
        $this->pengaturanModel->saveSetting('jam_operasional', $this->request->getPost('jam_operasional'));
        
        $this->logModel->log('Update Pengaturan', "Mengupdate pengaturan toko");
        return redirect()->to('/owner/pengaturan')->with('msg', 'Pengaturan berhasil disimpan');
    }
}