<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Kopi Teras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; background: #2c3e50; }
        .sidebar a { color: #ecf0f1; text-decoration: none; padding: 12px 20px; display: block; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; border-left: 4px solid #3498db; }
        .sidebar .nav-header { color: #95a5a6; padding: 12px 20px; font-size: 12px; text-transform: uppercase; }
        .content { padding: 20px; background: #f4f6f9; min-height: 100vh; }
        .card-stats { border-radius: 15px; transition: 0.3s; }
        .card-stats:hover { transform: translateY(-5px); }
        @media print {
            .sidebar, .no-print { display: none !important; }
            .content { margin: 0; padding: 0; }
            .card { border: none; }
        }
    </style>
    <link rel="stylesheet" href="<?= base_url('css/owner.css') ?>">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- SIDEBAR -->
        <div class="col-md-2 p-0 sidebar no-print">
            <div class="text-center py-4">
                <h4 class="text-white">☕ Kopi Teras</h4>
                <small class="text-muted">Owner Panel</small>
            </div>
            <div class="nav-header">📊 MAIN</div>
            <a href="/owner/dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a>
            
            <div class="nav-header">📈 LAPORAN</div>
            <a href="/owner/laporanPenjualan" class="active"><i class="bi bi-cart"></i> Penjualan</a>
            <a href="/owner/laporanLabaRugi"><i class="bi bi-graph-up"></i> Laba Rugi</a>
            <a href="/owner/laporanStok"><i class="bi bi-box"></i> Stok Bahan</a>
            
            <div class="nav-header">👥 MANAJEMEN</div>
            <a href="/owner/users"><i class="bi bi-people"></i> Admin</a>
            <a href="/owner/logAktivitas"><i class="bi bi-clock-history"></i> Log Aktivitas</a>
            
            <div class="nav-header">⚙️ SETTINGS</div>
            <a href="/owner/pengaturan"><i class="bi bi-gear"></i> Pengaturan</a>
            
            <hr class="bg-light">
            <a href="/logout" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>

        <!-- CONTENT -->
        <div class="col-md-10 content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Laporan Penjualan</h2>
                <div class="no-print">
                    <button onclick="window.print()" class="btn btn-secondary"><i class="bi bi-printer"></i> Print</button>
                    <a href="/owner/dashboard" class="btn btn-primary">Kembali</a>
                </div>
            </div>

            <!-- FILTER -->
            <div class="card mb-4 no-print">
                <div class="card-body">
                    <form method="get" class="row g-3">
                        <div class="col-md-3">
                            <label>Filter</label>
                            <select name="filter" class="form-select" onchange="this.form.submit()">
                                <option value="hari_ini" <?= $filter == 'hari_ini' ? 'selected' : '' ?>>Hari Ini</option>
                                <option value="minggu_ini" <?= $filter == 'minggu_ini' ? 'selected' : '' ?>>Minggu Ini</option>
                                <option value="bulan_ini" <?= $filter == 'bulan_ini' ? 'selected' : '' ?>>Bulan Ini</option>
                                <option value="custom" <?= $filter == 'custom' ? 'selected' : '' ?>>Custom</option>
                            </select>
                        </div>
                        <?php if ($filter == 'custom'): ?>
                        <div class="col-md-3">
                            <label>Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" value="<?= $tanggal_mulai ?>">
                        </div>
                        <div class="col-md-3">
                            <label>Tanggal Akhir</label>
                            <input type="date" name="tanggal_akhir" class="form-control" value="<?= $tanggal_akhir ?>">
                        </div>
                        <div class="col-md-3">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary d-block">Filter</button>
                        </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <!-- RINGKASAN -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card card-stats bg-primary text-white">
                        <div class="card-body">
                            <h5>Total Penjualan</h5>
                            <h2 class="display-6">Rp <?= number_format($total_penjualan, 0, ',', '.') ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-stats bg-success text-white">
                        <div class="card-body">
                            <h5>Total Pesanan</h5>
                            <h2 class="display-6"><?= count($pesanan) ?> Pesanan</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-stats bg-info text-white">
                        <div class="card-body">
                            <h5>Rata-rata per Pesanan</h5>
                            <h2 class="display-6">Rp <?= number_format(count($pesanan) > 0 ? $total_penjualan / count($pesanan) : 0, 0, ',', '.') ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL PESANAN -->
            <div class="card">
                <div class="card-header">
                    <h5>Daftar Pesanan</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID Order</th>
                                    <th>Pelanggan</th>
                                    <th>Meja</th>
                                    <th>Total</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($pesanan)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center">Belum ada data pesanan</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($pesanan as $p): ?>
                                        <tr>
                                            <td><?= $p->order_id ?></td>
                                            <td><?= $p->nama_pelanggan ?></td>
                                            <td><?= $p->meja ?></td>
                                            <td>Rp <?= number_format($p->total, 0, ',', '.') ?></td>
                                            <td><?= date('d/m/Y H:i', strtotime($p->tanggal)) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TOP MENU TERLARIS -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5>Menu Terlaris</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr><th>Menu</th><th>Total Terjual</th><th>Total Nominal</th></tr>
                            </thead>
                            <tbody>
                                <?php if (empty($detail_menu)): ?>
                                    <tr><td colspan="3" class="text-center">Belum ada data</td></tr>
                                <?php else: ?>
                                    <?php foreach ($detail_menu as $d): ?>
                                        <tr>
                                            <td><?= $d->nama ?></td>
                                            <td><?= $d->total_terjual ?> pcs</td>
                                            <td>Rp <?= number_format($d->total_nominal, 0, ',', '.') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>