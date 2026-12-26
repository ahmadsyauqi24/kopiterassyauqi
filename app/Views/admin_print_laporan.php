<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - KopiTeras</title>
    <style>
        body { font-family: 'Arial', sans-serif; color: #333; margin: 30px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #444; }
        th { background: #f2f2f2; padding: 10px; text-align: left; font-size: 12px; }
        td { padding: 8px; font-size: 12px; }
        .total-section { margin-top: 20px; float: right; width: 300px; }
        .total-row { display: flex; justify-content: space-between; padding: 5px 0; border-bottom: 1px solid #ddd; }
        .grand-total { font-weight: bold; color: #2ecc71; border-top: 2px solid #333; margin-top: 5px; padding-top: 5px; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #d4a373; border: none; font-weight: bold;">KLIK UNTUK CETAK (PRINT)</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer; background: #eee; border: 1px solid #ccc;">TUTUP</button>
    </div>

    <div class="header">
        <h1 style="margin: 0;">KopiTeras Dapur</h1>
        <p style="margin: 5px 0;">Laporan Penjualan & Pengeluaran Harian</p>
    </div>

    <div class="info">
        <strong>Tanggal Laporan:</strong> <?= date('d F Y', strtotime($filter_tanggal)) ?><br>
        <strong>Dicetak Pada:</strong> <?= date('d/m/Y H:i') ?>
    </div>

    <h3>1. RINCIAN PENJUALAN (MASUK)</h3>
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Order ID</th>
                <th>Pelanggan</th>
                <th>Meja</th>
                <th>Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($orders)): foreach($orders as $o): if($o['status_bayar'] == 'Lunas'): ?>
            <tr>
                <td><?= date('H:i', strtotime($o['tanggal'])) ?></td>
                <td><?= $o['order_id'] ?></td>
                <td><?= $o['nama_pelanggan'] ?></td>
                <td><?= $o['meja'] ?></td>
                <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
            </tr>
            <?php endif; endforeach; else: ?>
            <tr><td colspan="5" style="text-align: center;">Tidak ada data penjualan.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h3 style="margin-top: 30px;">2. RINCIAN PENGELUARAN (KELUAR)</h3>
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th>Nominal</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($log_kas_keluar)): foreach($log_kas_keluar as $l): ?>
            <tr>
                <td><?= date('H:i', strtotime($l['tanggal'])) ?></td>
                <td><?= $l['kategori'] ?></td>
                <td><?= $l['keterangan'] ?></td>
                <td>Rp <?= number_format($l['nominal'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="4" style="text-align: center;">Tidak ada data pengeluaran.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="total-section">
        <div class="total-row">
            <span>Total Pendapatan Kotor:</span>
            <span>Rp <?= number_format($kotor_tanggal, 0, ',', '.') ?></span>
        </div>
        <div class="total-row">
            <span>Pajak/Fee PG (2%):</span>
            <span style="color: red;">- Rp <?= number_format($potongan_pg, 0, ',', '.') ?></span>
        </div>
        <div class="total-row">
            <span>Total Pengeluaran:</span>
            <span style="color: red;">- Rp <?= number_format($total_keluar, 0, ',', '.') ?></span>
        </div>
        <div class="total-row grand-total">
            <span>PENDAPATAN BERSIH:</span>
            <span>Rp <?= number_format($bersih_tanggal, 0, ',', '.') ?></span>
        </div>
    </div>

</body>
</html>