<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/owner.css') ?>">
</head>
<body class="owner-standalone">
<div class="container mt-4">
    <h2>Manajemen Admin</h2>
    <a href="/owner/createUser" class="btn btn-success mb-3">+ Tambah Admin</a>
    <a href="/owner/dashboard" class="btn btn-secondary mb-3">Kembali</a>
    
    <?php if(session()->getFlashdata('msg')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('msg') ?></div>
    <?php endif; ?>
    
    <table class="table table-bordered">
        <thead>
            <tr><th>ID</th><th>Username</th><th>Nama Lengkap</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php foreach($users as $user): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= $user['username'] ?></td>
                <td><?= $user['nama_lengkap'] ?></td>
                <td><a href="/owner/deleteUser/<?= $user['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>