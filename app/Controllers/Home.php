<?php

namespace App\Controllers;

use App\Models\MenuModel;
use Config\Database;

class Home extends BaseController
{
    public function index() 
    { 
        return view('landing_page'); 
    }

    public function menu()
    {
        $db = \Config\Database::connect();
        
        // Ambil semua menu
        $all_menus = $db->table('m_menu')
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResultArray();
        
        $available_menus = [];
        
        foreach ($all_menus as $menu) {
            // Cek apakah menu punya resep
            $resep = $db->table('m_resep')
                ->where('menu_id', $menu['id'])
                ->get()
                ->getResultArray();
            
            // KALO TIDAK PUNYA RESEP = STOK HABIS (SKIP)
            if (empty($resep)) {
                continue;
            }
            
            // Cek stok bahan
            $stok_cukup = true;
            foreach ($resep as $r) {
                $bahan = $db->table('m_bahan_baku')
                    ->where('id', $r['bahan_id'])
                    ->get()
                    ->getRowArray();
                
                // Kalo bahan gak ada atau stok < kebutuhan
                if (!$bahan || $bahan['stok'] < $r['jumlah_pakai']) {
                    $stok_cukup = false;
                    break;
                }
            }
            
            // Tambahin flag stok_cukup ke menu
            $menu['stok_cukup'] = $stok_cukup;
            $available_menus[] = $menu;
        }
        
        $data['menu'] = $available_menus;
        
        return view('menu_pelanggan', $data);
    }

    /**
     * NOTE: the live checkout flow is handled by Checkout::index()
     * (see app/Config/Routes.php — the `checkout` route points there).
     * A duplicate copy of this logic with its own hardcoded Midtrans
     * key used to live here; it was removed so the two flows can't
     * drift out of sync. Checkout.php is now the single source of
     * truth for anything payment-related.
     */

    public function sukses()
    {
        $db = \Config\Database::connect();
        
        // Ambil data dari URL (dikirim dari frontend setelah bayar sukses)
        $order_id = $this->request->getGet('order_id');
        $nama     = $this->request->getGet('nama');
        $meja     = $this->request->getGet('meja');
        $total    = $this->request->getGet('total');
        $cart_raw = $this->request->getGet('cart');
        $cart     = json_decode($cart_raw, true);

        if ($order_id && !empty($cart)) {
            // 1. Simpan ke tabel t_order
            $db->table('t_order')->insert([
                'order_id'       => $order_id,
                'nama_pelanggan' => $nama,
                'meja'           => $meja,
                'total'          => $total,
                'status_bayar'   => 'Lunas',
                'tanggal'        => date('Y-m-d H:i:s')
            ]);

            // 2. Simpan setiap item ke t_order_detail
            foreach ($cart as $item) {
                $db->table('t_order_detail')->insert([
                    'order_id'  => $order_id,
                    'menu_id'   => $item['id'],
                    'menu_nama' => $item['nama'],
                    'qty'       => $item['qty'],
                    'harga'     => (int) preg_replace('/[^0-9]/', '', $item['harga'])
                ]);
            }
        }

        return view('sukses'); 
    }
}