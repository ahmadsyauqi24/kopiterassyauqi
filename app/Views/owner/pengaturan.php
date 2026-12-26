<!DOCTYPE html>
<html>
<head>
    <title>Pengaturan Toko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/owner.css') ?>">
</head>
<body class="owner-standalone">
<div class="container mt-4">
    <h2>Pengaturan Toko</h2>
    <a href="/owner/dashboard" class="btn btn-secondary mb-3">Kembali</a>
    
    <?php if(session()->getFlashdata('msg')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('msg') ?></div>
    <?php endif; ?>
    
    <form action="/owner/updatePengaturan" method="post">
        <div class="mb-3">
            <label>Nama Toko</label>
            <input type="text" name="nama_toko" class="form-control" value="<?= $settings['nama_toko'] ?? '' ?>">
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"><?= $settings['alamat'] ?? '' ?></textarea>
        </div>
        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="telepon" class="form-control" value="<?= $settings['telepon'] ?? '' ?>">
        </div>
        <div class="mb-3">
            <label>Jam Operasional</label>
            <input type="text" name="jam_operasional" class="form-control" value="<?= $settings['jam_operasional'] ?? '' ?>">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
</body>
</html>