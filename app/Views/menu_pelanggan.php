<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu | KopiTeras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('css/menu_pelanggan.css') ?>">
</head>
<body>

<div class="main-wrapper">
    <div class="header-section sticky-top">
        <div class="top-nav-bar">
            <a href="<?= base_url('/') ?>" class="btn-back-glass">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <div class="brand-title">KopiTeras</div>
        </div>
        
        <div class="info-row">
            <div class="input-bubble">
                <i class="fas fa-user icon-gold"></i>
                <input type="text" id="custName" placeholder="Nama Kamu..." required>
            </div>
            <div class="input-bubble table-input">
                <i class="fas fa-chair icon-gold"></i>
                <input type="number" id="custTable" placeholder="Meja" required>
            </div>
        </div>

        <div class="search-wrapper">
            <div class="search-bubble">
                <i class="fas fa-search icon-gold"></i>
                <input type="text" id="searchInput" placeholder="Cari kopi favoritmu...">
            </div>
        </div>

        <div class="category-tabs">
            <button class="cat-btn active" data-category="semua">Semua</button>
            <button class="cat-btn" data-category="Minuman">🥤 Minuman</button>
            <button class="cat-btn" data-category="Makanan">🍝 Makanan</button>
            <button class="cat-btn" data-category="Cemilan">🍪 Cemilan</button>
        </div>
    </div>

    <div id="menuList" class="pb-5">
    <?php if (!empty($menu)): ?>
        <?php foreach ($menu as $m): ?>
            <div class="menu-item-bubble" 
                 data-name="<?= strtolower(esc($m['nama'])) ?>" 
                 data-category="<?= esc($m['kategori']) ?>">
                
                <?php 
                    $path_foto = 'uploads/' . $m['gambar'];
                    if (!empty($m['gambar']) && file_exists(FCPATH . $path_foto)) {
                        $img_src = base_url($path_foto);
                    } else {
                        $img_src = base_url('images/default-menu.jpg');
                    }
                ?>
                
                <img src="<?= $img_src ?>" 
                     class="menu-img" 
                     alt="<?= esc($m['nama']) ?>"
                     onerror="this.src='https://via.placeholder.com/150?text=No+Image'">
                
                <div class="menu-info">
                    <div class="menu-name"><?= esc($m['nama']) ?></div>
                    <div class="menu-price">Rp <?= number_format($m['harga'], 0, ',', '.') ?></div>
                    <div class="menu-category"><?= esc($m['kategori']) ?></div>
                    <!-- STATUS PAKAI STOK_CUKUP, BUKAN STATUS DARI DATABASE -->
                    <div style="font-size: 0.7rem; color: <?= ($m['stok_cukup'] ?? false) ? '#27ae60' : '#e74c3c' ?>;">
                        ● <?= ($m['stok_cukup'] ?? false) ? 'Tersedia' : 'Habis' ?>
                    </div>
                </div>
                
                <div class="menu-actions">
                    <?php if ($m['stok_cukup'] ?? false): ?>
                        <div class="qty-control">
                            <button type="button" class="btn-qty minus" 
                                onclick="updateCart('<?= addslashes(esc($m['nama'])) ?>', <?= (int)$m['harga'] ?>, -1, '<?= (int)$m['id'] ?>')">
                                <i class="fas fa-minus"></i>
                            </button>
                            <span class="qty-number" id="qty-<?= $m['id'] ?>">0</span>
                            <button type="button" class="btn-qty plus" 
                                onclick="updateCart('<?= addslashes(esc($m['nama'])) ?>', <?= (int)$m['harga'] ?>, 1, '<?= $m['id'] ?>')">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    <?php else: ?>
                        <span class="badge bg-danger">Habis</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-center p-5">
            <p>Maaf, semua menu sedang habis 😢</p>
            <p style="font-size: 0.9rem; color: #999;">Silakan coba lagi nanti</p>
        </div>
    <?php endif; ?>
    </div>
</div>

<div class="order-bar" id="bottomBar">
    <div class="total-info">
        <div class="total-label">Total Pesanan</div>
        <div class="total-price" id="displayTotal">Rp 0</div>
    </div>
    <button type="button" class="btn-pesan-bubble" onclick="proceedToCheckout()">
        Pesan <i class="fas fa-arrow-right"></i>
        <span id="cartBadge" class="cart-badge" style="display: none;">0</span>
    </button>
</div>

<script>
    window.baseUrl = '<?= base_url() ?>';
</script>
<script src="<?= base_url('js/menu.js') ?>"></script>

</body>
</html>