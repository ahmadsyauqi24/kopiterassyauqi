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
        .stok-critical { background-color: #f8d7da !important; }
        .stok-warning { background-color: #fff3cd !important; }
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
            <a href="/owner/laporanStok" class="active"><i class="bi bi-box"></i> Stok Bahan</a>
            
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
                <h2>Laporan Stok Bahan Baku</h2>
                <div class="no-print">
                    <button onclick="window.print()" class="btn btn-secondary"><i class="bi bi-printer"></i> Print</button>
                    <a href="/owner/laporanStok?filter=semua" class="btn btn-outline-primary">Semua</a>
                    <a href="/owner/laporanStok?filter=menipis" class="btn btn-outline-warning">Stok Menipis</a>
                    <a href="/owner/dashboard" class="btn btn-primary">Kembali</a>
                </div>
            </div>

            <!-- RINGKASAN -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5>Total Jenis Bahan</h5>
                            <h2><?= count($bahan) ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-warning text-dark">
                        <div class="card-body">
                            <h5>Stok Menipis</h5>
                            <h2>
                                <?php 
                                    $menipis = 0;
                                    foreach ($bahan as $b) {
                                        if ($b->stok < $b->stok_min) $menipis++;
                                    }
                                    echo $menipis;
                                ?>
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5>Stok Aman</h5>
                            <h2><?= count($bahan) - $menipis ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL STOK -->
            <div class="card">
                <div class="card-header">
                    <h5>Daftar Stok Bahan Baku</h5>
                    <?php if ($filter == 'menipis'): ?>
                        <small class="text-warning">Menampilkan bahan dengan stok di bawah minimum</small>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Bahan</th>
                                    <th>Stok Saat Ini</th>
                                    <th>Satuan</th>
                                    <th>Stok Minimum</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($bahan)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data bahan baku</td>
                                    </tr>
                                <?php else: ?>
                                    <?php $no = 1; foreach ($bahan as $b): ?>
                                        <?php 
                                            $isCritical = $b->stok < $b->stok_min;
                                            $rowClass = $isCritical ? 'stok-critical' : '';
                                            $status = $isCritical ? '<span class="badge bg-danger">⚠️ Stok Menipis</span>' : '<span class="badge bg-success">✓ Aman</span>';
                                        ?>
                                        <tr class="<?= $rowClass ?>">
                                            <td><?= $no++ ?></td>
                                            <td><strong><?= $b->nama ?></strong></td>
                                            <td class="text-end"><?= number_format($b->stok, 2, ',', '.') ?></td>
                                            <td><?= $b->satuan ?></td>
                                            <td class="text-end"><?= number_format($b->stok_min, 2, ',', '.') ?></td>
                                            <td><?= $status ?></td>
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
                <strong>📌 Keterangan:</strong><br>
                - <span class="badge bg-danger">⚠️ Stok Menipis</span> = Stok saat ini kurang dari batas minimum yang ditentukan.<br>
                - Segera lakukan pembelian bahan baku untuk stok yang menipis agar operasional tetap berjalan lancar.
            </div>
        </div>
    </div>
</div>
</body>
</html>