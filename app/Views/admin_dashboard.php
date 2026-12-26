<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KopiTeras Dapur — Admin Panel</title>
    <link rel="stylesheet" href="<?= base_url('css/admin_dashboard.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- ======================================================== -->
<!-- NAVBAR -->
<!-- ======================================================== -->
<nav class="navbar">
    <a href="<?= base_url('admin') ?>" class="logo">
        <div class="logo-icon"><i class="fas fa-coffee"></i></div>
        KopiTeras Dapur
    </a>
    <div class="nav-actions">
        <a href="<?= base_url('admin/inventori') ?>" class="nav-btn">
            <i class="fas fa-warehouse"></i>
            <span>Manajemen Stok</span>
        </a>
        <button class="nav-btn" onclick="openModal('modalMenu')">
            <i class="fas fa-utensils"></i>
            <span>+ Menu</span>
        </button>
        <button class="nav-btn" onclick="openModal('modalBahan')">
            <i class="fas fa-boxes"></i>
            <span>+ Bahan</span>
        </button>
        <button class="nav-btn" onclick="openModal('modalKeluar')">
            <i class="fas fa-file-invoice-dollar"></i>
            <span>Kas Keluar</span>
        </button>
        <a href="<?= base_url('logout') ?>" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</nav>

<!-- Breadcrumb Navigation -->
<div class="breadcrumb-nav">
    <a href="<?= base_url('admin') ?>"><i class="fas fa-home"></i> Dashboard</a>
    <span class="separator">/</span>
    <span class="current">Kasir</span>
</div>

<!-- ======================================================== -->
<!-- HALAMAN UTAMA -->
<!-- ======================================================== -->
<div class="page">

    <!-- FLASH MESSAGE -->
    <?php if (session()->getFlashdata('msg')): ?>
    <div class="alert-msg" id="flashMsg">
        <i class="fas fa-check-circle"></i>
        <?= esc(session()->getFlashdata('msg')) ?>
    </div>
    <?php endif; ?>

    <!-- ---- STOK KRITIS ---- -->
    <?php if (!empty($stok_limit)): ?>
    <div class="shopping-card">
        <div class="shopping-header">
            <i class="fas fa-exclamation-triangle"></i>
            Daftar Belanja — Stok Kritis (<?= count($stok_limit) ?> item)
        </div>
        <div class="shopping-grid">
            <?php foreach ($stok_limit as $sl): ?>
            <div class="shopping-item">
                <div class="item-name"><?= esc($sl['nama']) ?></div>
                <div class="item-qty"><?= number_format((float)$sl['stok'], 2, ',', '.') ?></div>
                <div class="item-unit"><?= esc($sl['satuan']) ?> tersisa</div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

<!-- Quick Stats -->
<div class="quick-stats">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
        <div class="stat-number"><?= count($orders) ?></div>
        <div class="stat-label">Pesanan Hari Ini</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-box"></i></div>
        <div class="stat-number"><?= count($stok_limit) ?></div>
        <div class="stat-label">Stok Menipis</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-utensils"></i></div>
        <div class="stat-number"><?= count($menu_list) ?></div>
        <div class="stat-label">Total Menu</div>
    </div>
</div>  

    <!-- ---- RINGKASAN KEUANGAN ---- -->
    <div class="finance-card">
        <div class="finance-toolbar">
            <form action="<?= base_url('admin') ?>" method="GET" class="date-form">
                <input type="date" name="tanggal" class="date-input" value="<?= esc($filter_tanggal) ?>">
                <button type="submit" class="btn-sm"><i class="fas fa-search"></i> Cari</button>
            </form>
            <a href="<?= base_url('admin/print_laporan?tanggal=' . esc($filter_tanggal)) ?>"
               class="btn-print" target="_blank">
                <i class="fas fa-print"></i> Cetak Laporan
            </a>
        </div>
        <div class="finance-metrics">
            <div class="metric">
                <div class="metric-label">Kotor</div>
                <div class="metric-value">Rp <?= number_format($kotor_tanggal, 0, ',', '.') ?></div>
            </div>
            <div class="metric minus">
                <div class="metric-label">PG (2%)</div>
                <div class="metric-value">- Rp <?= number_format($potongan_pg, 0, ',', '.') ?></div>
            </div>
            <div class="metric minus">
                <div class="metric-label">Kas Keluar</div>
                <div class="metric-value">- Rp <?= number_format($total_keluar, 0, ',', '.') ?></div>
            </div>
            <div class="metric bersih">
                <div class="metric-label">Bersih</div>
                <div class="metric-value">Rp <?= number_format($bersih_tanggal, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>

    <!-- ==== BAGIAN PESANAN (FIX) ==== -->
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Meja</th>
                <th>Detail Pesanan</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($orders)): foreach ($orders as $o): ?>
            <tr>
                <td><span class="time-cell"><?= date('H:i', strtotime($o['tanggal'])) ?></span></td>
                <td><span class="meja-badge"><?= esc($o['meja']) ?></span></td>
                <td>
                    <div class="order-name"><?= esc($o['nama_pelanggan']) ?></div>

                    <div class="order-items">
                        <?php
                        if (!empty($details_grouped[$o['order_id']])) {
                            $items_text = [];
                            foreach ($details_grouped[$o['order_id']] as $d) {
                                $nama_menu = !empty($d['menu_nama']) ? $d['menu_nama'] : 'Menu dihapus';
                                $items_text[] = esc($nama_menu) . ' (' . (int)$d['qty'] . 'x)';
                            }
                            echo implode(', ', $items_text);
                        } else {
                            echo '<i>Detail tidak ditemukan</i>';
                        }
                        ?>
                    </div>
                </td>

                <td><span class="amount">Rp <?= number_format($o['total'], 0, ',', '.') ?></span></td>

                <td>
                    <?php if ($o['status_bayar'] === 'Lunas'): ?>
                        <span class="badge badge-success">Lunas</span>
                    <?php else: ?>
                        <span class="badge badge-warn"><?= esc($o['status_bayar']) ?></span>
                    <?php endif; ?>
                </td>

                <td>
                    <div class="tbl-actions">
                        <?php if ($o['status_bayar'] !== 'Lunas'): ?>
                        <form action="<?= base_url('admin/update_status/' . (int)$o['id'] . '/Lunas') ?>" method="POST">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-lunas"
                                onclick="return confirm('Yakin sudah bayar?')">
                                Lunas
                            </button>
                        </form>
                        <?php endif; ?>

                        <a href="<?= base_url('admin/print/' . esc($o['order_id'])) ?>" target="_blank" class="btn-icon">
                            <i class="fas fa-print"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        Belum ada pesanan hari ini.
                    </div>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
    <!-- ---- CATATAN PENGELUARAN ---- -->
    <div class="section-header">
        <div class="section-icon red"><i class="fas fa-arrow-circle-down"></i></div>
        <div class="section-title red">Catatan Pengeluaran Hari Ini</div>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Kategori</th>
                    <th>Nominal</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($log_kas_keluar)): foreach ($log_kas_keluar as $l): ?>
                <tr>
                    <td><span class="time-cell"><?= date('H:i', strtotime($l['tanggal'])) ?></span></td>
                    <td>
                        <span class="badge badge-danger">
                            <span class="badge-dot"></span>
                            <?= esc($l['kategori']) ?>
                        </span>
                    </td>
                    <td>
                        <span class="amount" style="color:var(--red-600);">
                            - Rp <?= number_format($l['nominal'], 0, ',', '.') ?>
                        </span>
                    </td>
                    <td style="color:var(--gray-400);font-size:13px;"><?= esc($l['keterangan']) ?></td>
                </tr>
                <?php endforeach; else: ?>
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <i class="fas fa-check-circle"></i>
                            Tidak ada pengeluaran hari ini.
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- ---- STOK GUDANG & MENU ---- -->
    <div class="grid-2">

<div class="stok-section-wrapper">
    <div class="stok-section-header">
        <h3><i class="fas fa-warehouse"></i> Stok Gudang</h3>
        <button class="stok-btn-add" onclick="openModal('modalBahan')">
            <i class="fas fa-plus"></i> Tambah Bahan
        </button>
    </div>

    <!-- Baris pencarian & entries kayak di foto -->
    <div class="stok-toolbar">
        <div class="stok-show-entries">
            Show 
            <select id="stokEntriesSelect">
                <option value="5">5</option>
                <option value="10" selected>10</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
            entries
        </div>
        <div class="stok-search">
            <label>Search:</label>
            <input type="text" id="stokSearchInput" placeholder="Cari bahan...">
        </div>
    </div>

    <!-- TABEL STOK GUDANG (style kayak foto) -->
    <div class="stok-table-wrapper">
        <table class="stok-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Bahan</th>
                    <th>Nama Bahan</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Stok</th>
                    <th>Min Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="stokTableBody">
                <?php if (!empty($bahan_dapur)): ?>
                    <?php $no = 1; foreach ($bahan_dapur as $b): 
                        $stok = (float)$b['stok'];
                        $min_stok = (float)$b['stok_min'];
                        $status = $stok <= $min_stok ? 'Kritis' : ($stok <= $min_stok * 1.5 ? 'Menipis' : 'Aman');
                        $statusClass = $stok <= $min_stok ? 'status-critical' : ($stok <= $min_stok * 1.5 ? 'status-warning' : 'status-ok');
                        $kode_bahan = 'BRG-' . str_pad($b['id'], 4, '0', STR_PAD_LEFT);
                    ?>
                    <tr data-nama="<?= strtolower(esc($b['nama'])) ?>">
                        <td><?= $no++ ?></td>
                        <td><?= $kode_bahan ?></td>
                        <td class="stok-nama-cell"><?= esc($b['nama']) ?></td>
                        <td>
                            <span class="stok-kategori-badge">
                                <i class="fas fa-box"></i> Bahan
                            </span>
                        </td>
                        <td><?= esc($b['satuan']) ?></td>
                        <td class="stok-angka-cell">
                            <span class="stok-nilai"><?= number_format($stok, 2, ',', '.') ?></span>
                        </td>
                        <td><?= number_format($min_stok, 2, ',', '.') ?></td>
                        <td>
                            <span class="stok-status-badge <?= $statusClass ?>">
                                <?php if ($status == 'Kritis'): ?>
                                    <i class="fas fa-exclamation-triangle"></i>
                                <?php elseif ($status == 'Menipis'): ?>
                                    <i class="fas fa-chart-line"></i>
                                <?php else: ?>
                                    <i class="fas fa-check-circle"></i>
                                <?php endif; ?>
                                <?= $status ?>
                            </span>
                        </td>
                        <td class="stok-aksi-cell">
                            <a href="<?= base_url('admin/edit_stok/' . (int)$b['id']) ?>" class="stok-btn-edit" title="Edit Stok">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?= base_url('admin/hapus_bahan/' . (int)$b['id']) ?>" 
                               onclick="return confirm('Hapus bahan <?= esc($b['nama']) ?>?')" 
                               class="stok-btn-delete" title="Hapus">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="stok-empty-row">
                            <i class="fas fa-box-open"></i> Belum ada bahan di gudang
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination kayak di foto -->
    <div class="stok-pagination">
        <div class="stok-info">
            Showing <span id="stokStartEntry">1</span> to <span id="stokEndEntry"><?= min(10, count($bahan_dapur)) ?></span> of <span id="stokTotalEntries"><?= count($bahan_dapur) ?></span> entries
        </div>
        <div class="stok-pagination-buttons">
            <button id="stokPrevBtn" class="stok-page-btn" disabled>Previous</button>
            <button id="stokNextBtn" class="stok-page-btn">Next</button>
        </div>
    </div>
</div>
        <!-- MENU & RESEP -->
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title">
                    <i class="fas fa-coffee"></i> Menu & Resep
                </div>
            </div>
            <table>
                <thead>
                    <tr><th>Menu</th><th>Harga</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php if (!empty($menu_list)): ?>
                        <?php foreach ($menu_list as $m): ?>
                        <tr>
                            <td class="primary"><?= esc($m['nama']) ?></td>
                            <td style="font-size:13px;color:var(--amber-600);font-weight:700;">
                                Rp <?= number_format($m['harga'], 0, ',', '.') ?>
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;align-items:center;">
                                    <button class="btn-resep"
                                            onclick="openResepModal(<?= (int)$m['id'] ?>, '<?= addslashes(esc($m['nama'])) ?>')">
                                        <i class="fas fa-flask"></i> Resep
                                    </button>
                                    <a href="<?= base_url('admin/hapus_menu/' . (int)$m['id']) ?>"
                                       onclick="return confirm('Hapus menu ini beserta resepnya?')"
                                       class="btn-trash" title="Hapus Menu">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3">
                                <div class="empty-state">
                                    <i class="fas fa-utensils"></i>
                                    Belum ada menu tersedia.
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div><!-- end .grid-2 -->

</div><!-- end .page -->


<!-- ========================================================
 MODAL: TAMBAH MENU -->
<!-- ======================================================== -->
<div class="modal-overlay" id="modalMenu">
    <div class="modal-box">
        <div class="modal-title"><i class="fas fa-utensils"></i> Tambah Menu Baru</div>
        <button class="modal-close" onclick="closeModal('modalMenu')">
            <i class="fas fa-times"></i>
        </button>
        <form action="<?= base_url('admin/simpan_menu') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Nama Menu</label>
                <input type="text" name="nama" class="form-control"
                       placeholder="Contoh: Es Kopi Susu" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Kategori --</option>
                    <option value="Minuman">Minuman</option>
                    <option value="Makanan">Makanan</option>
                    <option value="Cemilan">Cemilan</option>
                </select>
            </div>
            <div class="form-group">
                <label>Harga Jual (Rp)</label>
                <input type="number" name="harga" class="form-control"
                       placeholder="25000" min="0" required>
            </div>
            <div class="form-group">
                <label>Foto Menu (opsional)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>
            <button type="submit" class="btn-submit">Simpan Menu Baru</button>
        </form>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: TAMBAH BAHAN GUDANG -->
<!-- ======================================================== -->
<!-- MODAL: TAMBAH BAHAN -->
<div class="modal-overlay" id="modalBahan">
    <div class="modal-box">
        <div class="modal-title"><i class="fas fa-boxes"></i> Tambah Bahan Gudang</div>
        <button class="modal-close" onclick="closeModal('modalBahan')">&times;</button>
        <form action="<?= base_url('admin/tambah_bahan') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label>Nama Bahan</label>
                <input type="text" name="nama_bahan" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Merek (opsional)</label>
                <input type="text" name="merk" class="form-control" placeholder="Contoh: Indofood, Nestle, Kapal Api">
            </div>
            
            <div class="form-row-2">
                <div class="form-group">
                    <label>Stok Awal</label>
                    <input type="number" step="0.01" name="stok_awal" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Satuan</label>
                    <input type="text" name="satuan" class="form-control" required>
                </div>
            </div>
            
            <div class="form-row-2">
                <div class="form-group">
                    <label>Stok Minimum</label>
                    <input type="number" step="0.01" name="stok_min" class="form-control" value="5">
                </div>
                <div class="form-group">
                    <label>Harga Beli Total (Rp)</label>
                    <input type="number" name="harga_beli" class="form-control" value="0">
                </div>
            </div>
            
            <button type="submit" class="btn-submit">Simpan ke Gudang</button>
        </form>
    </div>
</div>
<!-- MODAL: TAMBAH MENU -->
<div class="modal-overlay" id="modalMenu">
    <div class="modal-box">
        <div class="modal-title"><i class="fas fa-utensils"></i> Tambah Menu Baru</div>
        <button class="modal-close" onclick="closeModal('modalMenu')">
            <i class="fas fa-times"></i>
        </button>
        <form action="<?= base_url('admin/simpan_menu') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Nama Menu</label>
                <input type="text" name="nama" class="form-control" placeholder="Contoh: Es Kopi Susu" required>
            </div>
            
            <!-- TAMBAHKAN INPUT MEREK DI SINI -->
            <div class="form-group">
                <label>Merek</label>
                <input type="text" name="merk" class="form-control" placeholder="Contoh: Starbucks, Kapal Api, Nestle (opsional)">
            </div>
            
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" class="form-control" required>
                    <option value="" disabled selected>-- Pilih Kategori --</option>
                    <option value="Minuman">Minuman</option>
                    <option value="Makanan">Makanan</option>
                    <option value="Cemilan">Cemilan</option>
                </select>
            </div>
            <div class="form-group">
                <label>Harga Jual (Rp)</label>
                <input type="number" name="harga" class="form-control" placeholder="25000" min="0" required>
            </div>
            <div class="form-group">
                <label>Foto Menu (opsional)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>
            <button type="submit" class="btn-submit">Simpan Menu Baru</button>
        </form>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL: ATUR RESEP (MULTI BAHAN) -->
<!-- ======================================================== -->
<div class="modal-overlay" id="modalResep">
    <div class="modal-box" style="max-width: 600px;">
        <div class="modal-title" id="resep_title">
            <i class="fas fa-flask"></i> Atur Resep
        </div>
        <button class="modal-close" onclick="closeModal('modalResep')">
            <i class="fas fa-times"></i>
        </button>
        
        <form action="<?= base_url('admin/simpan_resep') ?>" method="post" id="formResepMulti">
            <?= csrf_field() ?>
            <input type="hidden" name="menu_id" id="resep_menu_id">
            
            <div id="resepContainer">
                <div class="resep-row" id="resepTemplate" style="display: none;">
                    <div style="display: flex; gap: 8px; margin-bottom: 10px; align-items: center;">
                        <select name="bahan_id[]" class="form-control" style="flex: 2;">                            <option value="">-- Pilih Bahan --</option>
                            <?php foreach ($bahan_dapur as $b): ?>
                                <option value="<?= (int)$b['id'] ?>">
                                    <?= esc($b['nama']) ?> (<?= esc($b['satuan']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="number" step="0.01" name="jumlah_pakai[]" class="form-control" style="flex: 1;" placeholder="Jumlah">  
                        <button type="button" class="btn-remove-resep" style="background: var(--red-50); color: var(--red-600); border: none; padding: 8px 12px; border-radius: 8px; cursor: pointer;">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <button type="button" class="btn-add-resep" onclick="addResepRow()" style="background: var(--teal-50); color: var(--teal-600); border: none; padding: 8px 16px; border-radius: 8px; cursor: pointer; margin-bottom: 15px;">
                <i class="fas fa-plus"></i> Tambah Bahan Lagi
            </button>
            
            <div style="margin-top: 15px; display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn btn-amber" onclick="closeModal('modalResep')" style="background: var(--gray-400);">Batal</button>
                <button type="submit" class="btn btn-submit">Simpan Semua Resep</button>
            </div>
        </form>
    </div>
</div>


<!-- ======================================================== -->
<!-- MODAL: CATAT KAS KELUAR -->
<!-- ======================================================== -->
<div class="modal-overlay" id="modalKeluar">
    <div class="modal-box">
        <div class="modal-title"><i class="fas fa-file-invoice-dollar"></i> Catat Kas Keluar</div>
        <button class="modal-close" onclick="closeModal('modalKeluar')">
            <i class="fas fa-times"></i>
        </button>
        <form action="<?= base_url('admin/tambah_pengeluaran') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori" class="form-control"
                       placeholder="cth: Operasional, Listrik, Gaji" required>
            </div>
            <div class="form-group">
                <label>Nominal (Rp)</label>
                <input type="number" name="nominal" class="form-control"
                       placeholder="50000" min="1" required>
            </div>
            <div class="form-group">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3"
                          placeholder="Detail pengeluaran..."></textarea>
            </div>
            <button type="submit" class="btn-submit">Catat Pengeluaran</button>
        </form>
    </div>
</div>
<!-- Loading Spinner -->
<div id="loadingSpinner" style="display: none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: rgba(0,0,0,0.7); color: white; padding: 20px; border-radius: 12px; z-index: 9999;">
    <i class="fas fa-spinner fa-spin"></i> Memproses...
</div>

<!-- Pusher CDN (harus di atas) -->
<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>

<!-- Admin Dashboard JS (gabungan semua) -->
<script src="<?= base_url('js/admin_dashboard.js') ?>"></script></body>

</html> 