<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Menu | KopiTeras</title>
    <link rel="stylesheet" href="<?= base_url('/css/style.css') ?>">
</head>
<body>
    <div class="container">
        <div class="admin-card">
            <h2 style="color: var(--gold); margin-bottom: 20px;">Tambah Menu Baru</h2>
            <form action="<?= base_url('admin/simpan') ?>" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Menu</label>
                    <input type="text" name="nama" placeholder="Misal: Kopi Susu Aren" required>
                </div>
                <div class="form-group">
                    <label>Harga</label>
                    <input type="number" name="harga" placeholder="30000" required>
                </div>
                <div class="form-group">
                    <label>Gambar</label>
                    <input type="file" name="gambar" required>
                </div>
                <button type="submit" class="btn-gold">SIMPAN PRODUK</button>
                <a href="<?= base_url('admin') ?>" style="display:block; text-align:center; margin-top:15px; color:var(--text-muted); text-decoration:none;">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>