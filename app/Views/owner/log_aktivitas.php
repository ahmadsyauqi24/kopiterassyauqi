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
        @media print {
            .sidebar, .no-print { display: none !important; }
            .content { margin: 0; padding: 0; }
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
            <a href="/owner/laporanPenjualan"><i class="bi bi-cart"></i> Penjualan</a>
            <a href="/owner/laporanLabaRugi"><i class="bi bi-graph-up"></i> Laba Rugi</a>
            <a href="/owner/laporanStok"><i class="bi bi-box"></i> Stok Bahan</a>
            
            <div class="nav-header">👥 MANAJEMEN</div>
            <a href="/owner/users"><i class="bi bi-people"></i> Admin</a>
            <a href="/owner/logAktivitas" class="active"><i class="bi bi-clock-history"></i> Log Aktivitas</a>
            
            <div class="nav-header">⚙️ SETTINGS</div>
            <a href="/owner/pengaturan"><i class="bi bi-gear"></i> Pengaturan</a>
            
            <hr class="bg-light">
            <a href="/logout" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>

        <!-- CONTENT -->
        <div class="col-md-10 content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Log Aktivitas Admin</h2>
                <div class="no-print">
                    <button onclick="window.print()" class="btn btn-secondary"><i class="bi bi-printer"></i> Print</button>
                    <a href="/owner/dashboard" class="btn btn-primary">Kembali</a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5>Riwayat Aktivitas Admin / Kasir</h5>
                    <small>Semua aksi yang dilakukan oleh admin tercatat di sini</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Username</th>
                                    <th>Aksi</th>
                                    <th>Detail</th>
                                    <th>IP Address</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($logs)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada aktivitas yang tercatat</td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = 1; foreach ($logs as $log): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><strong><?= $log['username'] ?></strong></td>
                                            <td><span class="badge bg-info"><?= $log['aksi'] ?></span></td>
                                            <td><?= $log['detail'] ?? '-' ?></td>
                                            <td><?= $log['ip_address'] ?? '-' ?></td>
                                            <td><?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- KETERANGAN -->
            <div class="alert alert-secondary mt-4">
                <strong>📌 Informasi:</strong><br>
                - Log aktivitas mencatat semua aksi penting yang dilakukan admin seperti tambah/edit/hapus menu, update stok, proses pesanan, dll.<br>
                - Data ini berguna untuk monitoring dan audit keamanan.
            </div>
        </div>
    </div>
</div>
</body>
</html>