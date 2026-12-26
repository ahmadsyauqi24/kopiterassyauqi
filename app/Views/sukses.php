<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil | Kopi Teras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #fafafa; color: #2d241e; }
        .success-card { 
            max-width: 420px; width: 90%; background: white; 
            border-radius: 24px; padding: 40px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.03);
        }
        .btn-main { 
            background-color: #4b3621; color: white; border: none; 
            padding: 14px 28px; border-radius: 12px; font-weight: 600;
            transition: 0.3s; text-decoration: none; display: block;
        }
        .btn-main:hover { background-color: #2d241e; color: white; transform: translateY(-2px); }
        .icon-circle {
            width: 80px; height: 80px; background: #f0fff4; color: #22c55e;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 40px; margin: 0 auto 24px;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

    <div class="success-card text-center">
        <div class="icon-circle">✓</div>
        
        <h2 class="fw-bold mb-2">Pesanan Diterima!</h2>
        <p class="text-muted mb-4">Pembayaran sukses. Barista kami sedang menyiapkan pesanan terbaik untukmu. Silakan tunggu di meja.</p>
        
        <div class="p-3 bg-light rounded-4 mb-4">
            <small class="text-uppercase text-muted d-block mb-1" style="font-size: 10px; letter-spacing: 1px;">Status Pesanan</small>
            <span class="fw-bold text-success">DALAM PROSES (LUNAS)</span>
        </div>

        <a href="<?= base_url('menu') ?>" class="btn-main shadow-sm">Pesan Lagi</a>
    </div>

</body>
</html>