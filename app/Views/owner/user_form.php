<!DOCTYPE html>
<html>
<head>
    <title>Tambah Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/owner.css') ?>">
</head>
<body class="owner-standalone">
<div class="container mt-4">
    <h2>Tambah Admin Baru</h2>
    <form action="/owner/storeUser" method="post">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="/owner/users" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>