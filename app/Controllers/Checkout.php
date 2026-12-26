<?php

namespace App\Controllers;

use Config\Database;

class Checkout extends BaseController
{
    /**
     * Show the checkout page and generate a Midtrans Snap token
     * for the cart that is currently in the session/request.
     */
    public function index()
    {
        $session = session();

        $nama      = $this->request->getGet('nama')
            ?? $this->request->getPost('nama_pelanggan')
            ?? $session->get('nama_pelanggan')
            ?? 'Pelanggan';

        $meja = $this->request->getGet('meja')
            ?? $this->request->getPost('meja')
            ?? $session->get('meja')
            ?? '0';

        $cartData = $this->request->getGet('cart_data')
            ?? $this->request->getPost('cart_data')
            ?? $session->get('cart_data')
            ?? '[]';

        $cart = json_decode($cartData, true) ?? [];

        $totalBayar = $this->calculateTotal($cart);
        if ($totalBayar < 100) {
            $totalBayar = 10000;
        }

        $orderId = $this->generateOrderId();

        // Keep the order in session until the payment gateway confirms it.
        $session->set('temp_order', [
            'order_id' => $orderId,
            'nama'     => $nama,
            'meja'     => $meja,
            'total'    => $totalBayar,
            'cart'     => $cart,
        ]);

        try {
            $snapToken = $this->createSnapToken($orderId, $totalBayar, $nama);
        } catch (\Exception $e) {
            log_message('error', 'Midtrans Snap token error: ' . $e->getMessage());
            $snapToken = '';
        }

        return view('checkout', [
            'nama'      => $nama,
            'meja'      => $meja,
            'cart'      => $cart,
            'cart_json' => json_encode($cart),
            'total'     => $totalBayar,
            'snapToken' => $snapToken,
            'paymentError' => empty($snapToken)
                ? 'Layanan pembayaran tidak tersedia. Periksa konfigurasi kunci Midtrans, lalu coba lagi.'
                : '',
        ]);
    }

    /**
     * Webhook endpoint called by Midtrans whenever a transaction's
     * status changes (settlement, cancel, expire, etc).
     */
    public function notification()
    {
        $db = Database::connect();

        $notif = new \Midtrans\Notification();

        $transaction = $notif->transaction_status;
        $orderId     = $notif->order_id;
        $fraud       = $notif->fraud_status;

        $order = $db->table('t_order')->where('order_id', $orderId)->get()->getRow();

        if (($transaction === 'settlement' || $transaction === 'capture') && $fraud === 'accept') {
            if (!$order) {
                $this->finalizeOrder($orderId);
            } else {
                $db->table('t_order')->where('order_id', $orderId)->update(['status_bayar' => 'Lunas']);
            }
        } elseif ($transaction === 'cancel') {
            $db->table('t_order')->where('order_id', $orderId)->update(['status_bayar' => 'Canceled']);
        } elseif ($transaction === 'expire') {
            $db->table('t_order')->where('order_id', $orderId)->update(['status_bayar' => 'Expired']);
        }

        return $this->response->setJSON(['message' => 'OK'])->setStatusCode(200);
    }

    /**
     * Landing page the customer is redirected to after paying.
     * Confirms the transaction status directly with Midtrans before
     * showing the success page, in case the webhook hasn't fired yet.
     */
    public function finish()
    {
        $session = session();
        $orderId = $this->request->getGet('order_id');

        if (!$orderId) {
            return redirect()->to(base_url('menu'));
        }

        $status = $this->fetchTransactionStatus($orderId);

        switch ($status) {
            case 'settlement':
            case 'capture':
                $tempOrder = $session->get('temp_order');
                $exists    = Database::connect()->table('t_order')->where('order_id', $orderId)->get()->getRow();

                if (!$exists && $tempOrder && $tempOrder['order_id'] === $orderId) {
                    $this->finalizeOrder($orderId);
                }

                return view('sukses');

            case 'cancel':
                return redirect()->to(base_url('checkout'))
                    ->with('msg', '❌ Pembayaran dibatalkan. Silakan coba lagi.');

            case 'expire':
                return redirect()->to(base_url('checkout'))
                    ->with('msg', '⏰ Pembayaran kadaluarsa. Silakan pesan ulang.');

            default:
                return redirect()->to(base_url('checkout'))
                    ->with('msg', '⚠️ Pembayaran belum selesai. Silakan selesaikan pembayaran.');
        }
    }

    // ================================================================
    // HELPERS
    // ================================================================

    /**
     * Persist a paid order (header + detail rows), deduct stock for
     * every recipe ingredient used, and push a realtime notification
     * to the admin dashboard. Shared by the webhook and the finish page
     * so the two never drift out of sync.
     */
    private function finalizeOrder(string $orderId): void
    {
        $session   = session();
        $tempOrder = $session->get('temp_order');

        if (!$tempOrder || $tempOrder['order_id'] !== $orderId) {
            return;
        }

        $db = Database::connect();

        $db->table('t_order')->insert([
            'order_id'       => $orderId,
            'nama_pelanggan' => $tempOrder['nama'],
            'meja'           => $tempOrder['meja'],
            'total'          => $tempOrder['total'],
            'status_bayar'   => 'Lunas',
            'tanggal'        => date('Y-m-d H:i:s'),
        ]);

        foreach ($tempOrder['cart'] as $item) {
            $menu   = $db->table('m_menu')->where('nama', $item['nama'])->get()->getRow();
            $menuId = $menu->id ?? 0;
            $harga  = (int) preg_replace('/[^0-9]/', '', (string) $item['harga']);

            $db->table('t_order_detail')->insert([
                'order_id'     => $orderId,
                'menu_id'      => $menuId,
                'menu_nama'    => $item['nama'],
                'harga_satuan' => $harga,
                'qty'          => $item['qty'],
            ]);

            $this->deductStockForMenu($db, $menuId, (int) $item['qty'], $orderId);
        }

        $this->notifyAdmin($tempOrder, $orderId);

        $session->remove('temp_order');
    }

    /**
     * Deduct raw-material stock for every ingredient in a menu's recipe
     * and log the movement in the inventory ledger.
     */
    private function deductStockForMenu($db, int $menuId, int $qty, string $orderId): void
    {
        $resep = $db->table('m_resep')->where('menu_id', $menuId)->get()->getResult();

        foreach ($resep as $r) {
            $totalPotong = $r->jumlah_pakai * $qty;

            $db->query('UPDATE m_bahan_baku SET stok = stok - ? WHERE id = ?', [$totalPotong, $r->bahan_id]);

            $db->table('t_inventori_log')->insert([
                'bahan_id'    => $r->bahan_id,
                'tipe'        => 'keluar',
                'jumlah'      => $totalPotong,
                'keterangan'  => 'Penjualan ' . $orderId,
                'tanggal'     => date('Y-m-d H:i:s'),
            ]);
        }
    }

    /**
     * Push a realtime "new order" notification to the admin dashboard.
     * Failures here must never break the checkout flow.
     */
    private function notifyAdmin(array $tempOrder, string $orderId): void
    {
        try {
            $pusher = new \Pusher\Pusher(
                env('pusher.appKey'),
                env('pusher.appSecret'),
                env('pusher.appId'),
                ['cluster' => env('pusher.cluster', 'ap1'), 'useTLS' => true]
            );

            $pusher->trigger('my-channel', 'my-event', [
                'message'  => '📢 Pesanan baru dari ' . $tempOrder['nama'] . ' (Meja ' . $tempOrder['meja'] . ') - Rp ' . number_format($tempOrder['total'], 0, ',', '.'),
                'order_id' => $orderId,
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Pusher notification error: ' . $e->getMessage());
        }
    }

    /**
     * Request a Snap token from Midtrans for the given order.
     */
    private function createSnapToken(string $orderId, int $totalBayar, string $nama): string
    {
        $auth = base64_encode(env('midtrans.serverKey') . ':');

        $payload = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $totalBayar,
            ],
            'customer_details' => ['first_name' => substr($nama, 0, 20)],
        ];

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => 'https://api.sandbox.midtrans.com/snap/v1/transactions',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json', "Authorization: Basic {$auth}"],
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $response = curl_exec($curl);
        $curlError = curl_error($curl);
        curl_close($curl);

        if ($response === false) {
            throw new \RuntimeException('cURL error contacting Midtrans: ' . $curlError);
        }

        $res = json_decode($response, true);

        if (!isset($res['token'])) {
            throw new \RuntimeException('Midtrans did not return a token: ' . $response);
        }

        return $res['token'];
    }

    /**
     * Ask Midtrans for the current status of a transaction.
     */
    private function fetchTransactionStatus(string $orderId): string
    {
        $auth = base64_encode(env('midtrans.serverKey') . ':');

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => "https://api.sandbox.midtrans.com/v2/{$orderId}/status",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ["Authorization: Basic {$auth}"],
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $response = curl_exec($curl);
        curl_close($curl);

        $status = json_decode($response, true);

        return $status['transaction_status'] ?? '';
    }

    private function calculateTotal(array $cart): int
    {
        $total = 0;

        foreach ($cart as $item) {
            $harga = (int) preg_replace('/[^0-9]/', '', (string) ($item['harga'] ?? 0));
            $total += $harga * ($item['qty'] ?? 1);
        }

        return $total;
    }

    private function generateOrderId(): string
    {
        return 'KTR-' . date('YmdHis') . random_int(100, 999);
    }
}
