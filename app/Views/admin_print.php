<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Struk Dapur - KopiTeras</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 58mm; 
            margin: 0 auto;
            padding: 5px; /* Kurangin padding dikit biar muat */
            color: #000;
            background: #fff;
            font-size: 13px; /* Ukuran dasar naik dikit */
        }
        .header { text-align: center; margin-bottom: 10px; border-bottom: 2px dashed #000; padding-bottom: 5px; }
        .header h2 { margin: 0; font-size: 18px; }
        
        .info { margin-bottom: 10px; border-bottom: 1px solid #000; padding-bottom: 5px; }
        .info p { margin: 3px 0; line-height: 1.2; }
        
        .items { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .items th { border-bottom: 2px solid #000; padding: 5px 0; text-align: left; font-size: 14px; }
        .items td { border-bottom: 1px dashed #000; padding: 8px 0; text-align: left; vertical-align: top; }
        
        /* GEDEIN BAGIAN INI */
        .item-name { font-size: 16px; font-weight: bold; display: block; }
        .qty-box { font-size: 20px; font-weight: bold; } /* QTY GEDE BANGET BIAR JELAS */
        .note { font-size: 12px; font-style: italic; margin-top: 3px; }

        .footer { text-align: center; margin-top: 10px; border-top: 2px dashed #000; padding-top: 10px; }
        
        @media print {
            body { width: 100%; margin: 0; padding: 0; }
        }
    </style>
</head>
<body onload="window.print(); window.onafterprint = function(){ window.close(); }">

    <div class="header">
        <h2>KOPITERAS</h2>
        <p style="font-size: 14px; font-weight: bold;">--- PESANAN DAPUR ---</p>
    </div>

    <div class="info">
        <p><b>Meja:</b> <span style="font-size: 24px; font-weight: bold; background: #000; color: #fff; padding: 0 5px;"><?= $order['meja'] ?></span></p>
        <p><b>Order:</b> #<?= $order['order_id'] ?></p>
        <p><b>Nama:</b> <?= $order['nama_pelanggan'] ?></p>
        <p><b>Jam:</b> <?= date('H:i', strtotime($order['tanggal'])) ?></p>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>MENU</th>
                <th style="text-align: right;">QTY</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($details as $d): ?>
            <tr>
                <td>
                    <span class="item-name"><?= strtoupper($d['menu_nama']) ?></span>
                    <?php if(!empty($d['notes']) && $d['notes'] != '-'): ?>
                        <div class="note">** Note: <?= $d['notes'] ?></div>
                    <?php endif; ?>
                </td>
                <td style="text-align: right; vertical-align: middle;">
                    <span class="qty-box"><?= $d['qty'] ?>x</span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <h3 style="margin: 0;">SEGERA SIAPKAN!</h3>
        <p>*** <?= date('H:i:s') ?> ***</p>
    </div>

</body>
</html>