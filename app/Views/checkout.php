<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Konfirmasi Pembayaran | Kopi Teras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/checkout.css') ?>">
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?= esc(env('midtrans.clientKey') ?? '') ?>"></script>
</head>
<body>

<div class="checkout-container">
    <div class="checkout-card">
        <div class="card-header-coffee">
            <h3>☕ KOPI TERAS</h3>
            <p>Finalize your order</p>
        </div>
        
        <div class="info-row">
            <span class="info-label">👤 Nama Pelanggan</span>
            <span class="info-value"><?= !empty($nama) ? esc($nama) : 'Belum diisi' ?></span>
        </div>
        <div class="info-row">
            <span class="info-label">🪑 Nomor Meja</span>
            <span class="info-value"><?= !empty($meja) ? 'Meja ' . esc($meja) : 'Belum diisi' ?></span>
        </div>
        
        <div class="order-summary">
            <h4>📋 Detail Pesanan</h4>
            <?php if (!empty($cart) && is_array($cart)): ?>
                <?php foreach ($cart as $item): ?>
                <div class="cart-item">
                    <span class="item-name"><?= esc($item['nama']) ?> <span style="color:#888;">x<?= (int)($item['qty'] ?? 1) ?></span></span>
                    <span class="item-price">Rp <?= number_format((int)($item['harga'] ?? 0), 0, ',', '.') ?></span>
                </div>
                <?php endforeach; ?>
                <div class="total-row">
                    <span>Total</span>
                    <span>Rp <?= number_format($total ?? 0, 0, ',', '.') ?></span>
                </div>
            <?php else: ?>
                <p class="text-muted text-center mb-0">Tidak ada item dalam pesanan</p>
            <?php endif; ?>
        </div>
        
        <div class="p-4">
            <?php if (!empty($paymentError)): ?>
                <div class="alert alert-danger" role="alert">
                    <?= esc($paymentError) ?>
                </div>
            <?php endif; ?>
            <button id="pay-button" class="btn-pay w-100"
                data-token="<?= esc($snapToken ?? '') ?>"
                data-base-url="<?= esc(base_url()) ?>"
                data-name="<?= esc($nama ?? '') ?>"
                data-table="<?= esc($meja ?? '') ?>"
                data-total="<?= esc((string)($total ?? 0)) ?>"
                data-cart="<?= esc($cart_json ?? '[]') ?>">
                💳 BAYAR SEKARANG
            </button>
            <div class="back-link">
                <a href="<?= base_url('menu') ?>">← Kembali ke Menu</a>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('js/checkout.js') ?>"></script>

</body>
</html>