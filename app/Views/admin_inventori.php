<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Inventori KopiTeras</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --amber-50:#FAEEDA;--amber-100:#FAC775;--amber-400:#BA7517;
      --amber-600:#854F0B;--amber-800:#633806;
      --teal-50:#E1F5EE;--teal-400:#1D9E75;--teal-600:#0F6E56;
      --red-50:#FCEBEB;--red-400:#E24B4A;--red-600:#A32D2D;
      --green-50:#EAF3DE;--green-400:#639922;--green-600:#3B6D11;
      --gray-50:#F1EFE8;--gray-100:#D3D1C7;--gray-400:#888780;--gray-800:#444441;
    }
    *{box-sizing:border-box;margin:0;padding:0;}
    body{background:var(--gray-50);color:var(--gray-800);font-family:sans-serif;line-height:1.5;}
    .wrap{max-width:1000px;margin:0 auto;padding:2rem 1rem;}
    .top-bar{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;flex-wrap:wrap;gap:10px;}
    .brand h1{font-size:1.25rem;color:var(--amber-800);font-weight:800;text-transform:uppercase;}
    
    .nav-tabs{display:flex;gap:4px;background:var(--gray-100);padding:4px;border-radius:12px;margin-bottom:1.5rem;flex-wrap:wrap;}
    .nav-link{flex:1;border:none;background:none;padding:10px 14px;border-radius:8px;font-weight:600;color:var(--gray-400);cursor:pointer;transition:0.2s;font-size:13px;white-space:nowrap;}
    .nav-link.active{background:white;color:var(--amber-600);box-shadow:0 2px 4px rgba(0,0,0,0.05);}
    .nav-link:hover:not(.active){background:rgba(255,255,255,0.5);}

    .tab-content{display:none;}
    .tab-content.active{display:block;}

    .card{background:white;border-radius:16px;box-shadow:0 1px 3px rgba(0,0,0,0.08);padding:1.5rem;margin-bottom:1.5rem;}
    .card-title{font-size:15px;font-weight:800;color:var(--amber-800);margin-bottom:1rem;display:flex;align-items:center;gap:8px;}
    table{width:100%;border-collapse:collapse;}
    th{text-align:left;font-size:11px;text-transform:uppercase;color:var(--gray-400);padding:12px;border-bottom:1px solid var(--gray-50);letter-spacing:0.05em;}
    td{padding:12px;border-bottom:1px solid var(--gray-50);font-size:14px;vertical-align:middle;}
    tr:last-child td{border-bottom:none;}
    
    .badge{padding:4px 10px;border-radius:6px;font-size:11px;font-weight:700;display:inline-block;}
    .badge-green{background:var(--green-50);color:var(--green-600);}
    .badge-red{background:var(--red-50);color:var(--red-600);}
    .badge-amber{background:var(--amber-50);color:var(--amber-600);}

    .btn{padding:8px 16px;border-radius:8px;border:none;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:8px;font-size:13px;transition:opacity 0.2s;}
    .btn:hover{opacity:0.85;}
    .btn-teal{background:var(--teal-400);color:white;}
    .btn-dark{background:var(--gray-800);color:white;text-decoration:none;}
    .btn-amber{background:var(--amber-600);color:white;}

    .stok-form{display:flex;gap:6px;align-items:center;}
    .stok-input{padding:7px 10px;border:1px solid var(--gray-100);border-radius:8px;width:90px;font-size:13px;outline:none;}
    .stok-input:focus{border-color:var(--amber-400);}
    
    .history-item{display:flex;align-items:center;justify-content:space-between;padding:14px;border-bottom:1px solid var(--gray-50);transition:background 0.15s;}
    .history-item:last-child{border-bottom:none;}
    .history-item:hover{background:var(--gray-50);}
    .history-info{display:flex;align-items:center;gap:12px;}
    .history-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0;}
    .history-label{font-weight:600;font-size:14px;}
    .history-meta{font-size:12px;color:var(--gray-400);margin-top:2px;}
    .history-keterangan{font-size:11px;color:var(--gray-400);margin-top:2px;font-style:italic;}
    .history-amount{font-weight:700;font-size:16px;}
    .history-tipe{font-size:11px;margin-top:2px;text-align:right;}

    .flash-success{background:var(--teal-50);color:var(--teal-600);padding:12px 16px;border-radius:10px;margin-bottom:1rem;font-weight:700;display:flex;align-items:center;gap:8px;}
    
    .empty-state{text-align:center;padding:40px 20px;color:var(--gray-400);}
    .empty-state i{font-size:28px;display:block;margin-bottom:10px;opacity:0.5;}
  </style>
</head>
<body>

<div class="wrap">
  <header class="top-bar">
    <div class="brand"><h1><i class="fas fa-warehouse" style="margin-right:8px;color:var(--amber-400);"></i>KopiTeras <span style="font-weight:300">Inventori</span></h1></div>
    <a href="<?= base_url('admin') ?>" class="btn btn-dark">
      <i class="fas fa-arrow-left"></i> Kembali ke Kasir
    </a>
  </header>

  <?php if (session()->getFlashdata('msg')): ?>
  <div class="flash-success">
    <i class="fas fa-check-circle"></i>
    <?= esc(session()->getFlashdata('msg')) ?>
  </div>
  <?php endif; ?>

  <nav class="nav-tabs">
    <button class="nav-link active" onclick="openTab(event, 'tab-bahan')">
      <i class="fas fa-boxes"></i> Bahan Baku
    </button>
    <button class="nav-link" onclick="openTab(event, 'tab-menu')">
      <i class="fas fa-coffee"></i> Data Menu
    </button>
    <button class="nav-link" onclick="openTab(event, 'tab-history')">
      <i class="fas fa-history"></i> History Log
    </button>
    <button class="nav-link" onclick="openTab(event, 'tab-kas')">
      <i class="fas fa-wallet"></i> Kas Keluar
    </button>
  </nav>

<!-- TAB: BAHAN BAKU -->
<div id="tab-bahan" class="tab-content active">
    <div class="card">
        <div class="card-title"><i class="fas fa-boxes"></i> Stok Gudang Bahan Baku</div>
        <?php if (!empty($bahan_baku)): ?>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Merek</th>
                        <th>Satuan</th>
                        <th>Stok Saat Ini</th>
                        <th>Min. Stok</th>
                        <th>Tambah Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bahan_baku as $b): ?>
                    <tr>
                        <td><strong><?= esc($b['nama']) ?></strong></td>
                        <td><?= !empty($b['merk']) ? esc($b['merk']) : '-' ?></td>
                        <td><?= esc($b['satuan']) ?></td>
                        <td>
                            <span class="badge <?= ($b['stok'] <= $b['stok_min']) ? 'badge-red' : 'badge-green' ?>">
                                <?= (float)$b['stok'] ?>
                            </span>
                        </td>
                        <td><?= (float)$b['stok_min'] ?></td>
                        <td>
                            <form action="<?= base_url('admin/update_stok') ?>" method="post" class="stok-form">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                <input type="number" name="jumlah" step="0.01" placeholder="Qty" class="stok-input">
                                <button type="submit" class="btn btn-teal"><i class="fas fa-plus"></i> Update</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state"><i class="fas fa-box-open"></i>Belum ada bahan baku di gudang.</div>
        <?php endif; ?>
    </div>
</div>
  <!-- TAB: DATA MENU (DENGAN KOLOM MEREK) -->
  <div id="tab-menu" class="tab-content">
    <div class="card">
      <div class="card-title"><i class="fas fa-coffee"></i> Daftar Menu</div>
      <?php if (!empty($menus)): ?>
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th>Nama Menu</th>
              <th>Merek</th>
              <th>Kategori</th>
              <th>Harga</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($menus as $m): ?>
            <tr>
              <td><strong><?= esc($m['nama']) ?></strong></td>
              <td><?= !empty($m['merk']) ? '<span class="badge badge-amber">' . esc($m['merk']) . '</span>' : '-' ?></td>
              <td><span class="badge badge-amber"><?= esc($m['kategori'] ?? '-') ?></span></td>
              <td style="font-weight:700;">Rp <?= number_format($m['harga'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
      <div class="empty-state"><i class="fas fa-mug-hot"></i>Belum ada menu terdaftar.</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- TAB: HISTORY LOG -->
  <div id="tab-history" class="tab-content">
    <div class="card">
      <div class="card-title"><i class="fas fa-history"></i> History Log Inventori</div>
      <?php if (!empty($logs)): ?>
        <?php foreach ($logs as $l): 
          $isPositive = ($l['tipe'] === 'masuk');
          $color      = $isPositive ? 'var(--teal-400)' : 'var(--red-400)';
          $colorText  = $isPositive ? 'var(--teal-600)' : 'var(--red-600)';
          $sign       = $isPositive ? '+' : '-';
        ?>
        <div class="history-item">
          <div class="history-info">
            <div class="history-dot" style="background:<?= $color ?>"></div>
            <div>
              <div class="history-label"><?= esc($l['nama_bahan'] ?? 'Bahan #' . $l['bahan_id']) ?>
                <?php if (!empty($l['satuan'])): ?>
                  <span>(<?= esc($l['satuan']) ?>)</span>
                <?php endif; ?>
              </div>
              <div class="history-meta"><?= date('d M Y, H:i', strtotime($l['tanggal'])) ?></div>
              <?php if (!empty($l['keterangan'])): ?>
              <div class="history-keterangan"><?= esc($l['keterangan']) ?></div>
              <?php endif; ?>
            </div>
          </div>
          <div>
            <div class="history-amount" style="color:<?= $colorText ?>"><?= $sign ?><?= (float)$l['jumlah'] ?></div>
            <div><span class="badge <?= $isPositive ? 'badge-green' : 'badge-red' ?>"><?= esc($l['tipe']) ?></span></div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php else: ?>
      <div class="empty-state"><i class="fas fa-clipboard-list"></i>Belum ada pergerakan stok.</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- TAB: KAS KELUAR -->
  <div id="tab-kas" class="tab-content">
    <div class="card">
      <div class="card-title"><i class="fas fa-wallet"></i> Catatan Kas Keluar</div>
      <?php if (!empty($kas_keluar)): ?>
      <div class="table-responsive">
        <table>
          <thead>
            <tr><th>Tanggal</th><th>Kategori</th><th>Nominal</th><th>Keterangan</th></tr>
          </thead>
          <tbody>
            <?php foreach ($kas_keluar as $k): ?>
            <tr>
              <td><?= date('d/m/Y H:i', strtotime($k['tanggal'])) ?></td>
              <td><span class="badge badge-red"><?= esc($k['kategori']) ?></span></td>
              <td style="color:var(--red-600);">Rp <?= number_format($k['nominal'], 0, ',', '.') ?></td>
              <td><?= esc($k['keterangan']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
      <div class="empty-state"><i class="fas fa-receipt"></i>Belum ada catatan kas keluar.</div>
      <?php endif; ?>
    </div>
  </div>

</div>

<script>
function openTab(evt, tabName) {
  document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
  document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
  document.getElementById(tabName).classList.add('active');
  evt.currentTarget.classList.add('active');
}
</script>

</body>
</html>