<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Kopi Teras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar { min-height: 100vh; background: #2c3e50; }
        .sidebar a { color: #ecf0f1; text-decoration: none; padding: 12px 20px; display: block; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; border-left: 4px solid #3498db; }
        .sidebar .nav-header { color: #95a5a6; padding: 12px 20px; font-size: 12px; text-transform: uppercase; }
        .content { padding: 20px; background: #f4f6f9; min-height: 100vh; }
        .stat-card { border-radius: 20px; padding: 20px; transition: 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        .stat-card:hover { transform: translateY(-5px); }
        .bg-gradient-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .bg-gradient-success { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .bg-gradient-danger { background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%); }
        .bg-gradient-warning { background: linear-gradient(135deg, #f2994a 0%, #f2c94c 100%); }
        .detail-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #eee; }
        .border-bottom-dashed { border-bottom: 2px dashed #e0e0e0; padding-bottom: 15px; margin-bottom: 15px; }
        .filter-card { background: white; border-radius: 15px; padding: 20px; margin-bottom: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .periode-badge { background: #e9ecef; padding: 8px 15px; border-radius: 20px; font-size: 14px; }
        @media print { .sidebar, .no-print { display: none !important; } .content { margin: 0; padding: 0; } }
    </style>
    <link rel="stylesheet" href="<?= base_url('css/owner.css') ?>">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- SIDEBAR -->
        <div class="col-md-2 p-0 sidebar no-print">
            <div class="text-center py-4"><h4 class="text-white">☕ Kopi Teras</h4><small class="text-muted">Owner Panel</small></div>
            <div class="nav-header">📊 MAIN</div>
            <a href="/owner/dashboard"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <div class="nav-header">📈 LAPORAN</div>
            <a href="/owner/laporanPenjualan"><i class="bi bi-cart"></i> Penjualan</a>
            <a href="/owner/laporanLabaRugi" class="active"><i class="bi bi-graph-up"></i> Laba Rugi</a>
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
                <h2><i class="bi bi-graph-up"></i> Laporan Laba Rugi</h2>
                <div class="no-print">
                    <span class="periode-badge"><i class="bi bi-calendar"></i> <?= $judul_periode ?? 'Hari Ini' ?></span>
                    <a href="/owner/print_laba_rugi?filter=<?= $filter ?? 'hari_ini' ?>&tanggal_mulai=<?= $tanggal_mulai ?? '' ?>&tanggal_akhir=<?= $tanggal_akhir ?? '' ?>" class="btn btn-dark ms-2" target="_blank"><i class="bi bi-printer"></i> Cetak</a>
                    <a href="/owner/dashboard" class="btn btn-primary ms-2">Kembali</a>
                </div>
            </div>

            <!-- FILTER -->
            <div class="filter-card no-print">
                <form method="get" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold mb-1">Periode</label>
                        <select name="filter" class="form-select" onchange="this.form.submit()">
                            <option value="hari_ini" <?= ($filter ?? 'hari_ini') == 'hari_ini' ? 'selected' : '' ?>>📅 Hari Ini</option>
                            <option value="minggu_ini" <?= ($filter ?? '') == 'minggu_ini' ? 'selected' : '' ?>>📆 Minggu Ini</option>
                            <option value="bulan_ini" <?= ($filter ?? '') == 'bulan_ini' ? 'selected' : '' ?>>📆 Bulan Ini</option>
                            <option value="custom" <?= ($filter ?? '') == 'custom' ? 'selected' : '' ?>>🎯 Custom</option>
                        </select>
                    </div>
                    <?php if (($filter ?? '') == 'custom'): ?>
                    <div class="col-md-3"><label class="form-label fw-bold mb-1">Dari</label><input type="date" name="tanggal_mulai" class="form-control" value="<?= $tanggal_mulai ?? '' ?>"></div>
                    <div class="col-md-3"><label class="form-label fw-bold mb-1">Sampai</label><input type="date" name="tanggal_akhir" class="form-control" value="<?= $tanggal_akhir ?? '' ?>"></div>
                    <div class="col-md-3"><button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Tampilkan</button></div>
                    <?php endif; ?>
                </form>
            </div>

         <div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="stat-card bg-gradient-primary text-white">
            <h6><i class="bi bi-cash-stack"></i> PENDAPATAN</h6>
            <h2 class="mb-0">Rp <?= number_format($pendapatan, 0, ',', '.') ?></h2>
            <small>Total penjualan</small>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card bg-gradient-danger text-white">
            <h6><i class="bi bi-percent"></i> PAJAK MIDTRANS</h6>
            <h2 class="mb-0">Rp <?= number_format($potongan_midtrans, 0, ',', '.') ?></h2>
            <small>2% dari penjualan</small>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card bg-gradient-warning text-white">
            <h6><i class="bi bi-receipt"></i> PENGELUARAN</h6>
            <h2 class="mb-0">Rp <?= number_format($pengeluaran, 0, ',', '.') ?></h2>
            <small>Operasional</small>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card bg-gradient-success text-white">
            <h6><i class="bi bi-trophy"></i> LABA BERSIH</h6>
            <h2 class="mb-0">Rp <?= number_format($laba_bersih, 0, ',', '.') ?></h2>
            <small>Keuntungan bersih</small>
        </div>
    </div>
</div>

           <div class="detail-row"><span><i class="bi bi-cart-check"></i> <strong>Pendapatan Kotor</strong></span><span class="fw-bold text-success">+ Rp <?= number_format($pendapatan, 0, ',', '.') ?></span></div>
<div class="detail-row"><span><i class="bi bi-percent"></i> <strong>Potongan Pajak Midtrans (2%)</strong></span><span class="fw-bold text-danger">- Rp <?= number_format($potongan_midtrans, 0, ',', '.') ?></span></div>
<div class="detail-row"><span><i class="bi bi-receipt"></i> <strong>Pengeluaran Operasional</strong></span><span class="fw-bold text-danger">- Rp <?= number_format($pengeluaran, 0, ',', '.') ?></span></div>
<div class="detail-row bg-light rounded p-3 mt-2" style="background: #e8f5e9 !important;">
    <span><i class="bi bi-trophy"></i> <strong class="fs-5">LABA BERSIH</strong></span>
    <span class="fw-bold text-success fs-4">Rp <?= number_format($laba_bersih, 0, ',', '.') ?></span>
</div>

            <!-- GRAFIK -->
            <div class="card mt-4">
                <div class="card-header bg-white fw-bold"><i class="bi bi-bar-chart"></i> Grafik Penjualan 7 Hari Terakhir</div>
                <div class="card-body">
                    <canvas id="salesChart" height="100"></canvas>
                </div>
            </div>

            <div class="alert alert-info mt-3 small">
                <i class="bi bi-info-circle"></i> <strong>Keterangan:</strong>
                <ul class="mb-0 mt-1">
                    <li><strong>Pendapatan Kotor:</strong> Total penjualan yang sudah lunas (settlement)</li>
                    <li><strong>HPP:</strong> Biaya bahan baku yang digunakan</li>
                    <li><strong>Pengeluaran:</strong> Biaya operasional (kas keluar)</li>
                    <li><strong>Laba Bersih:</strong> Pendapatan - HPP - Pengeluaran</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode(array_column($grafik, 'tanggal')) ?>,
            datasets: [{
                label: 'Penjualan (Rp)',
                data: <?= json_encode(array_column($grafik, 'total')) ?>,
                borderColor: '#3498db',
                backgroundColor: 'rgba(52,152,219,0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' }, tooltip: { callbacks: { label: (ctx) => 'Rp ' + ctx.raw.toLocaleString('id-ID') } } }
        }
    });
</script>
</body>
</html>