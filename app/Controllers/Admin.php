<?php

namespace App\Controllers;

use Config\Database;
use App\Models\LogActivityModel;

class Admin extends BaseController
{
    protected $logModel;
    protected $db;
    protected $validation;

    // ================================================================
    // KONSTRUKTOR - CEK AKSES & INIT LOG
    // ================================================================
    public function __construct()
    {
        // Cek login dulu
        if (!session()->get('logged_in')) {
            redirect()->to('/login')->send();
            exit();
        }
        
        // Kalau yang login adalah OWNER, tolak akses ke semua halaman admin
        if (session()->get('role') == 'owner') {
            redirect()->to('/owner/dashboard')->with('msg', 'Anda tidak memiliki akses ke halaman admin')->send();
            exit();
        }
        
        // Init database dan validation
        $this->db = \Config\Database::connect();
        $this->validation = \Config\Services::validation();
        
        // Init log model untuk mencatat aktivitas admin
        $this->logModel = new LogActivityModel();
    }

    // ================================================================
    // DASHBOARD UTAMA
    // ================================================================
    public function index()
    {
        $filter_tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');
        
        // Validasi format tanggal
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $filter_tanggal)) {
            $filter_tanggal = date('Y-m-d');
        }

        $data['orders'] = $this->db->table('t_order')
            ->where('DATE(tanggal)', $filter_tanggal)
            ->orderBy('tanggal', 'DESC')
            ->get()
            ->getResultArray();

        $all_details = $this->db->table('t_order_detail')
            ->select('order_id, menu_nama, qty')
            ->get()
            ->getResultArray();

        $details_grouped = [];
        foreach ($all_details as $d) {
            $order_id_key = $d['order_id'];
            if (!isset($details_grouped[$order_id_key])) {
                $details_grouped[$order_id_key] = [];
            }
            $details_grouped[$order_id_key][] = [
                'menu_nama' => !empty($d['menu_nama']) ? htmlspecialchars($d['menu_nama']) : 'Menu Tidak Diketahui',
                'qty'       => (int)$d['qty']
            ];
        }
        $data['details_grouped'] = $details_grouped;

        $data['bahan_dapur'] = $this->db->table('m_bahan_baku')
            ->select('id, nama, stok, stok_min, satuan')
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResultArray();

        $data['stok_limit'] = $this->db->table('m_bahan_baku')
            ->select('id, nama, stok, stok_min, satuan')
            ->where('stok <= stok_min')
            ->get()
            ->getResultArray();

        $data['menu_list'] = $this->db->table('m_menu')
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResultArray();

        $kotor_tanggal = $this->db->table('t_order')
            ->selectSum('total')
            ->where('status_bayar', 'Lunas')
            ->where('DATE(tanggal)', $filter_tanggal)
            ->get()
            ->getRowArray()['total'] ?? 0;

        $data['total_keluar'] = $this->db->table('t_kas')
            ->selectSum('nominal')
            ->where('jenis', 'Keluar')
            ->where('DATE(tanggal)', $filter_tanggal)
            ->get()
            ->getRowArray()['nominal'] ?? 0;

        $data['log_kas_keluar'] = $this->db->table('t_kas')
            ->where('jenis', 'Keluar')
            ->where('DATE(tanggal)', $filter_tanggal)
            ->get()
            ->getResultArray();

        $data['kotor_tanggal']  = $kotor_tanggal;
        $data['potongan_pg']    = ($kotor_tanggal * 2) / 100;
        $data['bersih_tanggal'] = $kotor_tanggal - $data['total_keluar'] - $data['potongan_pg'];
        $data['filter_tanggal'] = $filter_tanggal;

        return view('admin_dashboard', $data);
    }

    // ================================================================
    // MANAJEMEN PESANAN
    // ================================================================
    public function simpan_pesanan()
    {
        // Validasi input dasar
        $rules = [
            'total' => 'required|numeric|greater_than[0]',
            'items' => 'required'
        ];
        
        if (!$this->validation->setRules($rules)->run($this->request->getPost())) {
            return redirect()->back()->with('msg', 'Data pesanan tidak valid!');
        }

        $nama_pelanggan = htmlspecialchars(trim($this->request->getPost('nama_pelanggan') ?? 'Pelanggan'));
        $meja           = htmlspecialchars(trim($this->request->getPost('meja') ?? '0'));
        $total          = (int)$this->request->getPost('total');
        $items_json     = $this->request->getPost('items');
        
        $items = json_decode($items_json, true);
        
        // Validasi items
        if (!is_array($items) || empty($items)) {
            return redirect()->back()->with('msg', 'Item pesanan kosong!');
        }
        
        $order_id = 'ORD-' . date('YmdHis') . '-' . rand(100, 999);

        try {
            $this->db->table('t_order')->insert([
                'order_id'       => $order_id,
                'nama_pelanggan' => $nama_pelanggan,
                'meja'           => $meja,
                'total'          => $total,
                'status_bayar'   => 'Belum Bayar',
                'tanggal'        => date('Y-m-d H:i:s'),
            ]);

            if ($items && is_array($items)) {
                foreach ($items as $item) {
                    $menu_id = (int)($item['id'] ?? 0);
                    $qty_beli = (int)($item['qty'] ?? 0);

                    if ($menu_id <= 0 || $qty_beli <= 0) continue;

                    $menu = $this->db->table('m_menu')->where('id', $menu_id)->get()->getRowArray();

                    if ($menu) {
                        $this->db->table('t_order_detail')->insert([
                            'order_id'     => $order_id,
                            'menu_id'      => $menu_id,
                            'menu_nama'    => $menu['nama'],
                            'qty'          => $qty_beli,
                            'harga_satuan' => $menu['harga']
                        ]);
                    }
                }
            }

            // Catat log aktivitas
            $this->logModel->log('Simpan Pesanan', "Pesanan baru dari $nama_pelanggan (Meja $meja) - Total Rp " . number_format($total, 0, ',', '.'));

            // Kirim notifikasi ke Pusher
            $this->sendPusherNotification($nama_pelanggan, $meja, $total, $order_id);

            return redirect()->to(base_url('admin'))->with('msg', '✅ Pesanan berhasil disimpan!');
            
        } catch (\Exception $e) {
            log_message('error', 'Error simpan pesanan: ' . $e->getMessage());
            return redirect()->back()->with('msg', 'Gagal menyimpan pesanan!');
        }
    }

    // ================================================================
    // PUSHER NOTIFICATION (DIPISAHKAN)
    // ================================================================
    private function sendPusherNotification($nama_pelanggan, $meja, $total, $order_id)
    {
        try {
            $options = [
                'cluster' => env('pusher.cluster', 'ap1'),
                'useTLS'  => true,
            ];

            $pusher = new \Pusher\Pusher(
                env('pusher.appKey'),
                env('pusher.appSecret'),
                env('pusher.appId'),
                $options
            );

            $pusher->trigger('my-channel', 'my-event', [
                'message' => '📢 Pesanan baru dari ' . $nama_pelanggan . ' (Meja ' . $meja . ') - Rp ' . number_format($total, 0, ',', '.'),
                'order_id' => $order_id
            ]);
            
        } catch (\Exception $e) {
            log_message('error', 'Pusher notification error: ' . $e->getMessage());
            // Jangan hentikan proses kalau pusher error
        }
    }

    // ================================================================
    // UPDATE STATUS PESANAN & KURANGI STOK OTOMATIS
    // ================================================================
    public function update_status($id, $status)
    {
        // Validasi ID
        if (!is_numeric($id) || $id <= 0) {
            return redirect()->to(base_url('admin'))->with('msg', 'ID pesanan tidak valid!');
        }
        
        // Validasi status
        $allowed_status = ['Lunas', 'Belum Bayar', 'Batal'];
        if (!in_array($status, $allowed_status)) {
            return redirect()->to(base_url('admin'))->with('msg', 'Status tidak valid!');
        }

        try {
            $order = $this->db->table('t_order')->where('id', $id)->get()->getRowArray();

            if (!$order) {
                return redirect()->to(base_url('admin'))->with('msg', 'Order tidak ditemukan!');
            }

            if ($order['status_bayar'] === 'Lunas') {
                return redirect()->to(base_url('admin'))->with('msg', 'Order sudah berstatus Lunas sebelumnya.');
            }

            $this->db->table('t_order')->where('id', $id)->update(['status_bayar' => $status]);

            // Catat log
            $this->logModel->log('Update Status Pesanan', "Pesanan ID: $id -> status: $status");

            if ($status === 'Lunas') {
                $this->processStokReduction($order['order_id']);
            }

            return redirect()->to(base_url('admin'))->with('msg', 'Status diperbarui & stok otomatis dipotong!');
            
        } catch (\Exception $e) {
            log_message('error', 'Error update status: ' . $e->getMessage());
            return redirect()->to(base_url('admin'))->with('msg', 'Gagal update status!');
        }
    }

    // ================================================================
    // PROSES PENGURANGAN STOK (DIPISAHKAN)
    // ================================================================
    private function processStokReduction($order_id)
    {
        try {
            $details = $this->db->table('t_order_detail')
                ->where('order_id', $order_id)
                ->get()
                ->getResultArray();

            foreach ($details as $d) {
                $menu_id  = (int)($d['menu_id'] ?? 0);
                $qty_beli = (int)($d['qty'] ?? 0);

                if ($menu_id <= 0 || $qty_beli <= 0) continue;

                $resep = $this->db->table('m_resep')
                    ->where('menu_id', $menu_id)
                    ->get()
                    ->getResultArray();

                foreach ($resep as $r) {
                    $bahan_id     = (int)($r['bahan_id'] ?? 0);
                    $jumlah_pakai = (float)($r['jumlah_pakai'] ?? 0);
                    $total_potong = $jumlah_pakai * $qty_beli;

                    if ($bahan_id <= 0 || $total_potong == 0) continue;

                    // Update stok pakai Query Builder
                    $this->db->table('m_bahan_baku')
                        ->set('stok', "stok - {$total_potong}", false)
                        ->where('id', $bahan_id)
                        ->update();

                    $this->db->table('t_inventori_log')->insert([
                        'bahan_id'   => $bahan_id,
                        'tipe'       => 'keluar',
                        'jumlah'     => $total_potong,
                        'keterangan' => 'Penjualan ' . $order_id,
                        'tanggal'    => date('Y-m-d H:i:s'),
                    ]);
                }
            }
        } catch (\Exception $e) {
            log_message('error', 'Error process stok reduction: ' . $e->getMessage());
            throw $e;
        }
    }

    // ================================================================
    // MANAJEMEN RESEP
    // ================================================================
    public function simpan_resep()
    {
        try {
            $menu_id = (int)$this->request->getPost('menu_id');
            $bahan_ids = $this->request->getPost('bahan_id');
            $jumlah_pakai = $this->request->getPost('jumlah_pakai');
            
            if (!$menu_id || empty($bahan_ids)) {
                return redirect()->back()->with('msg', 'Data resep tidak lengkap!');
            }
            
            // Hapus semua resep lama untuk menu ini
            $this->db->table('m_resep')->where('menu_id', $menu_id)->delete();
            
            // Insert resep baru (bisa banyak bahan)
            $success = 0;
            foreach ($bahan_ids as $key => $bahan_id) {
                if (!empty($bahan_id) && !empty($jumlah_pakai[$key]) && $jumlah_pakai[$key] > 0) {
                    $this->db->table('m_resep')->insert([
                        'menu_id' => $menu_id,
                        'bahan_id' => (int)$bahan_id,
                        'jumlah_pakai' => (float)$jumlah_pakai[$key]
                    ]);
                    $success++;
                }
            }
            
            // Catat log
            $this->logModel->log('Update Resep', "Update resep menu ID: $menu_id, $success bahan");
            
            if ($success > 0) {
                return redirect()->back()->with('msg', $success . ' bahan berhasil diikat ke menu!');
            } else {
                return redirect()->back()->with('msg', 'Gagal menyimpan resep!');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Error simpan resep: ' . $e->getMessage());
            return redirect()->back()->with('msg', 'Terjadi kesalahan!');
        }
    }

    public function get_resep($menu_id)
    {
        try {
            $menu_id = (int)$menu_id;
            
            if ($menu_id <= 0) {
                return $this->response->setJSON([]);
            }
            
            $resep = $this->db->table('m_resep')
                ->select('m_resep.*, m_bahan_baku.nama as bahan_nama, m_bahan_baku.satuan')
                ->join('m_bahan_baku', 'm_bahan_baku.id = m_resep.bahan_id')
                ->where('menu_id', $menu_id)
                ->get()
                ->getResultArray();
            
            return $this->response->setJSON($resep);
            
        } catch (\Exception $e) {
            log_message('error', 'Error get resep: ' . $e->getMessage());
            return $this->response->setJSON([]);
        }
    }
    
    public function hapus_resep($id)
    {
        try {
            $id = (int)$id;
            
            if ($id <= 0) {
                return redirect()->back()->with('msg', 'ID tidak valid!');
            }
            
            $this->db->table('m_resep')->where('id', $id)->delete();
            
            $this->logModel->log('Hapus Resep', "Menghapus resep ID: $id");
            return redirect()->back()->with('msg', 'Resep berhasil dihapus!');
            
        } catch (\Exception $e) {
            log_message('error', 'Error hapus resep: ' . $e->getMessage());
            return redirect()->back()->with('msg', 'Terjadi kesalahan!');
        }
    }

    // ================================================================
    // MANAJEMEN MENU
    // ================================================================
    public function simpan_menu()
    {
        try {
            // Validasi input
            $rules = [
                'nama' => 'required|min_length[3]',
                'harga' => 'required|numeric|greater_than[0]',
                'kategori' => 'required'
            ];
            
            if (!$this->validation->setRules($rules)->run($this->request->getPost())) {
                return redirect()->back()->with('msg', 'Data menu tidak valid: ' . implode(', ', $this->validation->getErrors()));
            }
            
            $fileGambar = $this->request->getFile('gambar');
            $namaBaru = null;

            if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
                // Validasi tipe file
                $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                if (!in_array($fileGambar->getMimeType(), $allowedTypes)) {
                    return redirect()->back()->with('msg', 'Tipe file tidak diizinkan! Hanya JPG, PNG, GIF');
                }
                
                // Validasi ukuran (max 2MB)
                if ($fileGambar->getSize() > 2 * 1024 * 1024) {
                    return redirect()->back()->with('msg', 'Ukuran file terlalu besar! Maks 2MB');
                }
                
                $namaBaru = $fileGambar->getRandomName();
                $fileGambar->move(FCPATH . 'uploads', $namaBaru);
            }

            $data = [
                'nama'     => htmlspecialchars(trim($this->request->getPost('nama'))),
                'merk'     => htmlspecialchars(trim($this->request->getPost('merk'))),
                'kategori' => htmlspecialchars(trim($this->request->getPost('kategori'))),
                'harga'    => (int)$this->request->getPost('harga'),
                'gambar'   => $namaBaru,
                'status'   => 'Tersedia'
            ];

            $menuModel = new \App\Models\MenuModel();
            if ($menuModel->save($data)) {
                $this->logModel->log('Tambah Menu', "Menambah menu: " . $this->request->getPost('nama'));
                return redirect()->to('/admin')->with('msg', 'Menu Berhasil Ditambahkan!');
            } else {
                return redirect()->back()->with('msg', 'Gagal Menyimpan Menu');
            }
            
        } catch (\Exception $e) {
            log_message('error', 'Error simpan menu: ' . $e->getMessage());
            return redirect()->back()->with('msg', 'Terjadi kesalahan!');
        }
    }

    public function hapus_menu($id)
    {
        try {
            $id = (int)$id;
            
            if ($id <= 0) {
                return redirect()->back()->with('msg', 'ID menu tidak valid!');
            }
            
            // Ambil nama menu untuk log
            $menu = $this->db->table('m_menu')->where('id', $id)->get()->getRowArray();
            $nama_menu = $menu['nama'] ?? 'ID:' . $id;
            
            $this->db->table('m_menu')->where('id', $id)->delete();
            $this->db->table('m_resep')->where('menu_id', $id)->delete();
            
            $this->logModel->log('Hapus Menu', "Menghapus menu: $nama_menu");
            return redirect()->back()->with('msg', 'Menu berhasil dihapus!');
            
        } catch (\Exception $e) {
            log_message('error', 'Error hapus menu: ' . $e->getMessage());
            return redirect()->back()->with('msg', 'Terjadi kesalahan!');
        }
    }

    // ================================================================
    // MANAJEMEN BAHAN BAKU & GUDANG
    // ================================================================
public function tambah_bahan()
{
    try {
        // Validasi input
        $rules = [
            'nama_bahan' => 'required|min_length[3]|max_length[100]',
            'stok_awal' => 'required|numeric|greater_than_equal_to[0]',
            'satuan' => 'required|min_length[1]|max_length[20]',
            'harga_beli' => 'permit_empty|numeric|greater_than_equal_to[0]'
        ];
        
        if (!$this->validation->setRules($rules)->run($this->request->getPost())) {
            $errors = $this->validation->getErrors();
            $error_msg = implode(', ', $errors);
            return redirect()->back()->with('msg', 'Data bahan tidak valid: ' . $error_msg);
        }

        $nama       = htmlspecialchars(trim($this->request->getPost('nama_bahan')), ENT_QUOTES, 'UTF-8');
        $merk       = htmlspecialchars(trim($this->request->getPost('merk') ?? ''), ENT_QUOTES, 'UTF-8');
        $stok_awal  = (float)$this->request->getPost('stok_awal');
        $satuan     = htmlspecialchars(trim($this->request->getPost('satuan')), ENT_QUOTES, 'UTF-8');
        $stok_min   = (float)($this->request->getPost('stok_min') ?? 5);
        $harga_beli = (int)($this->request->getPost('harga_beli') ?? 0);

        // Cek duplikat nama bahan
        $cek = $this->db->table('m_bahan_baku')
            ->where('nama', $nama)
            ->get()
            ->getRowArray();
        
        if ($cek) {
            return redirect()->back()->with('msg', 'Bahan dengan nama "' . $nama . '" sudah ada!');
        }

        $this->db->table('m_bahan_baku')->insert([
            'nama'       => $nama,
            'merk'       => $merk,
            'stok'       => $stok_awal,
            'satuan'     => $satuan,
            'stok_min'   => $stok_min,
            'harga_beli' => $harga_beli,
        ]);

        $this->logModel->log('Tambah Bahan', "Menambah bahan: $nama ($satuan) stok: $stok_awal");
        return redirect()->back()->with('msg', '✅ Bahan berhasil ditambahkan!');
        
    } catch (\Exception $e) {
        log_message('error', 'Error tambah bahan: ' . $e->getMessage());
        return redirect()->back()->with('msg', '❌ Terjadi kesalahan: ' . $e->getMessage());
    }
}

public function hapus_bahan($id)
{
    try {
        $id = (int)$id;
        
        if ($id <= 0) {
            return redirect()->back()->with('msg', 'ID bahan tidak valid!');
        }

        // Cek apakah bahan sedang dipake di resep
        $cek_resep = $this->db->table('m_resep')
            ->where('bahan_id', $id)
            ->countAllResults();
        
        if ($cek_resep > 0) {
            return redirect()->back()->with('msg', '❌ Bahan tidak bisa dihapus karena sedang digunakan di resep!');
        }

        $bahan = $this->db->table('m_bahan_baku')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$bahan) {
            return redirect()->back()->with('msg', 'Bahan tidak ditemukan!');
        }

        // Log sebelum hapus
        $this->db->table('t_inventori_log')->insert([
            'bahan_id'   => $id,
            'tipe'       => 'hapus',
            'jumlah'     => $bahan['stok'],
            'keterangan' => 'Item dihapus dari gudang: ' . $bahan['nama'],
            'tanggal'    => date('Y-m-d H:i:s'),
        ]);

        $this->db->table('m_bahan_baku')->where('id', $id)->delete();

        $this->logModel->log('Hapus Bahan', "Menghapus bahan: " . ($bahan['nama'] ?? 'ID:' . $id));
        return redirect()->back()->with('msg', '✅ Item berhasil dihapus dari gudang!');
        
    } catch (\Exception $e) {
        log_message('error', 'Error hapus bahan: ' . $e->getMessage());
        return redirect()->back()->with('msg', '❌ Terjadi kesalahan: ' . $e->getMessage());
    }
}

public function update_stok()
{
    try {
        // Validasi input
        $rules = [
            'id' => 'required|numeric|greater_than[0]',
            'jumlah' => 'required|numeric'
        ];
        
        if (!$this->validation->setRules($rules)->run($this->request->getPost())) {
            $errors = $this->validation->getErrors();
            return redirect()->back()->with('msg', 'Data tidak valid: ' . implode(', ', $errors));
        }

        $id     = (int)$this->request->getPost('id');
        $jumlah = (float)$this->request->getPost('jumlah');

        if ($jumlah == 0) {
            return redirect()->back()->with('msg', 'Jumlah tidak boleh 0!');
        }

        $bahan = $this->db->table('m_bahan_baku')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$bahan) {
            return redirect()->back()->with('msg', 'Bahan tidak ditemukan!');
        }

        $stok_baru = $bahan['stok'] + $jumlah;
        
        // Cek stok tidak negatif
        if ($stok_baru < 0) {
            return redirect()->back()->with('msg', '❌ Stok tidak bisa negatif! Stok saat ini: ' . $bahan['stok']);
        }
        
        // Update stok
        $this->db->table('m_bahan_baku')
            ->where('id', $id)
            ->update(['stok' => $stok_baru]);

        // Catat log inventori
        $this->db->table('t_inventori_log')->insert([
            'bahan_id'   => $id,
            'tipe'       => ($jumlah > 0) ? 'masuk' : 'keluar',
            'jumlah'     => abs($jumlah),
            'keterangan' => 'Update manual stok oleh ' . (session()->get('username') ?? 'Admin'),
            'tanggal'    => date('Y-m-d H:i:s'),
        ]);

        $this->logModel->log('Update Stok', "Update stok bahan: {$bahan['nama']}, perubahan: $jumlah, stok baru: $stok_baru");
        
        $status = ($jumlah > 0) ? 'ditambahkan' : 'dikurangi';
        return redirect()->back()->with('msg', "✅ Stok berhasil $status! Stok sekarang: $stok_baru " . $bahan['satuan']);
        
    } catch (\Exception $e) {
        log_message('error', 'Error update stok: ' . $e->getMessage());
        return redirect()->back()->with('msg', '❌ Terjadi kesalahan: ' . $e->getMessage());
    }
}

    // ================================================================
    // KEUANGAN & PENGELUARAN
    // ================================================================
    public function tambah_pengeluaran()
    {
        try {
            // Validasi input
            $rules = [
                'kategori' => 'required',
                'nominal' => 'required|numeric|greater_than[0]'
            ];
            
            if (!$this->validation->setRules($rules)->run($this->request->getPost())) {
                return redirect()->back()->with('msg', 'Data pengeluaran tidak valid!');
            }
            
            $this->db->table('t_kas')->insert([
                'jenis'      => 'Keluar',
                'kategori'   => htmlspecialchars(trim($this->request->getPost('kategori'))),
                'nominal'    => (int)$this->request->getPost('nominal'),
                'keterangan' => htmlspecialchars(trim($this->request->getPost('keterangan'))),
                'created_by' => session()->get('username'),
            ]);
            
            $this->logModel->log('Tambah Pengeluaran', "Kategori: " . $this->request->getPost('kategori') . ", Rp " . number_format($this->request->getPost('nominal'), 0, ',', '.'));
            return redirect()->back()->with('msg', 'Pengeluaran berhasil dicatat!');
            
        } catch (\Exception $e) {
            log_message('error', 'Error tambah pengeluaran: ' . $e->getMessage());
            return redirect()->back()->with('msg', 'Terjadi kesalahan!');
        }
    }

    // ================================================================
    // HALAMAN INVENTORI
    // ================================================================
    public function inventori()
    {
        try {
            $data['menus']      = $this->db->table('m_menu')->orderBy('nama', 'ASC')->get()->getResultArray();
            $data['bahan_baku'] = $this->db->table('m_bahan_baku')->orderBy('nama', 'ASC')->get()->getResultArray();
            $data['kas_keluar'] = $this->db->table('t_kas')
                ->where('jenis', 'Keluar')
                ->orderBy('tanggal', 'DESC')
                ->get()
                ->getResultArray();

            $data['logs'] = $this->db->table('t_inventori_log')
                ->join('m_bahan_baku', 'm_bahan_baku.id = t_inventori_log.bahan_id', 'left')
                ->select('t_inventori_log.*, m_bahan_baku.nama AS nama_bahan, m_bahan_baku.satuan')
                ->orderBy('t_inventori_log.tanggal', 'DESC')
                ->get()
                ->getResultArray();

            return view('admin_inventori', $data);
            
        } catch (\Exception $e) {
            log_message('error', 'Error inventori: ' . $e->getMessage());
            return redirect()->back()->with('msg', 'Terjadi kesalahan!');
        }
    }

    // ================================================================
    // PRINT STRUK & LAPORAN
    // ================================================================
    public function print($order_id)
    {
        try {
            $order_id = htmlspecialchars(trim($order_id));
            
            if (empty($order_id)) {
                return redirect()->to(base_url('admin'))->with('msg', 'ID order tidak valid!');
            }
            
            $data['order']   = $this->db->table('t_order')->where('order_id', $order_id)->get()->getRowArray();
            $data['details'] = $this->db->table('t_order_detail')
                ->where('order_id', $order_id)
                ->get()
                ->getResultArray();
                
            if (!$data['order']) {
                return redirect()->to(base_url('admin'))->with('msg', 'Order tidak ditemukan!');
            }
            
            return view('admin_print', $data);
            
        } catch (\Exception $e) {
            log_message('error', 'Error print: ' . $e->getMessage());
            return redirect()->to(base_url('admin'))->with('msg', 'Terjadi kesalahan!');
        }
    }

    public function print_laporan()
    {
        try {
            $filter_tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');
            
            // Validasi format tanggal
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $filter_tanggal)) {
                $filter_tanggal = date('Y-m-d');
            }

            $kotor = $this->db->table('t_order')
                ->selectSum('total')
                ->where('status_bayar', 'Lunas')
                ->where('DATE(tanggal)', $filter_tanggal)
                ->get()
                ->getRowArray()['total'] ?? 0;

            $total_keluar = $this->db->table('t_kas')
                ->selectSum('nominal')
                ->where('jenis', 'Keluar')
                ->where('DATE(tanggal)', $filter_tanggal)
                ->get()
                ->getRowArray()['nominal'] ?? 0;

            $data['filter_tanggal'] = $filter_tanggal;
            $data['orders']         = $this->db->table('t_order')->where('DATE(tanggal)', $filter_tanggal)->get()->getResultArray();
            $data['log_kas_keluar'] = $this->db->table('t_kas')->where('jenis', 'Keluar')->where('DATE(tanggal)', $filter_tanggal)->get()->getResultArray();
            $data['kotor_tanggal']  = $kotor;
            $data['total_keluar']   = $total_keluar;
            $data['potongan_pg']    = ($kotor * 2) / 100;
            $data['bersih_tanggal'] = $kotor - $total_keluar - $data['potongan_pg'];

            return view('admin_print_laporan', $data);
            
        } catch (\Exception $e) {
            log_message('error', 'Error print laporan: ' . $e->getMessage());
            return redirect()->to(base_url('admin'))->with('msg', 'Terjadi kesalahan!');
        }
    }
}