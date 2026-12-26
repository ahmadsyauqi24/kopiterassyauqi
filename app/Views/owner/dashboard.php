<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner - Kopi Teras</title>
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
        .bg-gradient-info { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .bg-gradient-warning { background: linear-gradient(135deg, #f2994a 0%, #f2c94c 100%); }
        @media print { .sidebar, .no-print { display: none !important; } .content { margin: 0; padding: 0; } }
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
            <a href="/owner/dashboard" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
            
            <div class="nav-header">📈 LAPORAN</div>
            <a href="/owner/laporanPenjualan"><i class="bi bi-cart"></i> Penjualan</a>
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
                <h2><i class="bi bi-speedometer2"></i> Dashboard Owner</h2>
                <div>
                    <strong><?= session()->get('nama_lengkap') ?></strong><br>
                    <small class="text-muted">Role: <?= session()->get('role') ?></small>
                </div>
            </div>

            <!-- 4 CARD STATS -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="stat-card bg-gradient-primary text-white">
                        <h6><i class="bi bi-people"></i> TOTAL KARYAWAN</h6>
                        <h2 class="mb-0"><?= $total_admin ?? 0 ?></h2>
                        <small>Admin aktif</small>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-card bg-gradient-success text-white">
                        <h6><i class="bi bi-cash-stack"></i> PENJUALAN HARI INI</h6>
                        <h2 class="mb-0">Rp <?= number_format($penjualan_hari_ini ?? 0, 0, ',', '.') ?></h2>
                        <small>Total penjualan</small>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-card bg-gradient-info text-white">
                        <h6><i class="bi bi-cart-check"></i> PESANAN HARI INI</h6>
                        <h2 class="mb-0"><?= $pesanan_hari_ini ?? 0 ?></h2>
                        <small>Jumlah pesanan</small>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-card bg-gradient-warning text-white">
                        <h6><i class="bi bi-exclamation-triangle"></i> STOK MENIPIS</h6>
                        <h2 class="mb-0"><?= $stok_menipis ?? 0 ?></h2>
                        <small>Bahan baku</small>
                    </div>
                </div>
            </div>

            <!-- GRAFIK PENJUALAN -->
            <div class="card mt-4">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-bar-chart"></i> Grafik Penjualan 7 Hari Terakhir
                </div>
                <div class="card-body">
                    <canvas id="salesChart" height="100"></canvas>
                </div>
            </div>

            <!-- MENU CEPAT & INFORMASI -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-white fw-bold">
                            <i class="bi bi-grid"></i> Menu Cepat
                        </div>
                        <div class="card-body">
                            <a href="/owner/users" class="btn btn-primary w-100 mb-2"><i class="bi bi-people"></i> Manajemen Karyawan</a>
                            <a href="/owner/laporanPenjualan" class="btn btn-success w-100 mb-2"><i class="bi bi-cart"></i> Laporan Penjualan</a>
                            <a href="/owner/laporanLabaRugi" class="btn btn-info w-100 mb-2"><i class="bi bi-graph-up"></i> Laporan Laba Rugi</a>
                            <a href="/owner/pengaturan" class="btn btn-secondary w-100 mb-2"><i class="bi bi-gear"></i> Pengaturan Toko</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header bg-white fw-bold">
                            <i class="bi bi-info-circle"></i> Informasi
                        </div>
                        <div class="card-body">
                            <p>Selamat datang di panel owner Kopi Teras.</p>
                            <p>Anda dapat:</p>
                            <ul>
                                <li>✅ Mengelola karyawan (tambah/hapus admin)</li>
                                <li>✅ Melihat laporan penjualan</li>
                                <li>✅ Melihat laporan laba rugi (termasuk pajak Midtrans 2%)</li>
                                <li>✅ Melihat laporan stok bahan baku</li>
                                <li>✅ Melihat log aktivitas admin</li>
                                <li>✅ Mengatur pengaturan toko</li>
                            </ul>
                        </div>
                    </div>
                </div>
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
            plugins: {
                legend: { position: 'top' },
                tooltip: { callbacks: { label: (ctx) => 'Rp ' + ctx.raw.toLocaleString('id-ID') } }
            }
        }
    });
</script>
</body>
</html>