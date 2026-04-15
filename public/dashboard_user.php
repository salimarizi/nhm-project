<content>
<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/config.php';

require_login();
$user = current_user();
if (!$user) { header('Location: ./'); exit; }
// Hanya user biasa yang boleh akses
if ($user['role_name'] !== 'user') {
switch ($user['role_name']) {
case 'admin_utama': header('Location: dashboard_admin.php'); break;
case 'admin_stok': header('Location: dashboard_stock.php'); break;
case 'atasan': header('Location: dashboard_boss.php'); break;
}
exit;
}

$conn = get_db_connection(); // harus PDO
$view = isset($_GET['view']) ? $_GET['view'] : 'ajukan';

// Hitung notifikasi sederhana untuk user (menggunakan prepared statements)
$uid = (int)$user['id'];

$reqPendingCount = $reqApprovedCount = $reqRejectedCount = 0;
$reimPendingCount = $reimApprovedCount = $reimRejectedCount = 0;
$pickupPendingCount = $pickupCompletedCount = 0;

try {
$stmt = $conn->prepare("SELECT COUNT(*) AS c FROM requests WHERE user_id = :uid AND status = :status");
$stmt->execute([':uid' => $uid, ':status' => 'pending']);
$reqPendingCount = (int)$stmt->fetchColumn();


$stmt->execute([':uid' => $uid, ':status' => 'approved']);
$reqApprovedCount = (int)$stmt->fetchColumn();

$stmt->execute([':uid' => $uid, ':status' => 'rejected']);
$reqRejectedCount = (int)$stmt->fetchColumn();

$stmt2 = $conn->prepare("SELECT COUNT(*) AS c FROM reimbursements WHERE user_id = :uid AND status = :status");
$stmt2->execute([':uid' => $uid, ':status' => 'pending']);
$reimPendingCount = (int)$stmt2->fetchColumn();

$stmt2->execute([':uid' => $uid, ':status' => 'approved']);
$reimApprovedCount = (int)$stmt2->fetchColumn();

$stmt2->execute([':uid' => $uid, ':status' => 'rejected']);
$reimRejectedCount = (int)$stmt2->fetchColumn();

// Hitung notifikasi untuk pengambilan stok
$stmt3 = $conn->prepare("SELECT COUNT(*) AS c FROM stock_pickups WHERE user_id = :uid AND status = :status");
$stmt3->execute([':uid' => $uid, ':status' => 'pending']);
$pickupPendingCount = (int)$stmt3->fetchColumn();

$stmt3->execute([':uid' => $uid, ':status' => 'completed']);
$pickupCompletedCount = (int)$stmt3->fetchColumn();


} catch (PDOException $e) {
// jika ada error, biarkan count 0 dan bisa dicatat pada log jika perlu
// error_log($e->getMessage());
}

$notifTotal = $reqPendingCount + $reimPendingCount + $reqApprovedCount + $reqRejectedCount + $reimApprovedCount + $reimRejectedCount + $pickupPendingCount + $pickupCompletedCount;
?>

<!DOCTYPE html>

<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="assets/styles.css" rel="stylesheet" />
</head>
<body>
  <nav class="navbar navbar-dark navbar-expand-lg app-navbar mb-2">
    <div class="container-fluid">
      <a class="navbar-brand d-flex align-items-center gap-2" href="#">
        <img src="../img/logo.png" alt="Logo" class="logo">
        <span class="fw-semibold">PT NHM</span>
      </a>
      <div class="ms-auto d-flex align-items-center gap-3">
        <div class="notif-wrap">
          <a href="#" class="notif-bell text-decoration-none" data-notif-trigger>
            <i class="fa-solid fa-bell"></i>
            <?php if ($notifTotal>0){ ?><span class="badge bg-warning text-dark"><?php echo $notifTotal; ?></span><?php } ?>
          </a>
          <div class="notif-panel">
            <div class="panel-header"><i class="fa-solid fa-bell"></i> Notifikasi</div>
            <div class="panel-body">
              <div class="panel-item"><span>Pengajuan Pending</span><span class="badge bg-warning text-dark"><?php echo $reqPendingCount; ?></span></div>
              <div class="panel-item"><span>Pengajuan Disetujui</span><span class="badge bg-success"><?php echo $reqApprovedCount; ?></span></div>
              <div class="panel-item"><span>Pengajuan Ditolak</span><span class="badge bg-secondary"><?php echo $reqRejectedCount; ?></span></div>
              <div class="panel-item"><span>Reimb Pending</span><span class="badge bg-warning text-dark"><?php echo $reimPendingCount; ?></span></div>
              <div class="panel-item"><span>Reimb Disetujui</span><span class="badge bg-success"><?php echo $reimApprovedCount; ?></span></div>
              <div class="panel-item"><span>Reimb Ditolak</span><span class="badge bg-secondary"><?php echo $reimRejectedCount; ?></span></div>
              <div class="panel-item"><span>Pengambilan Pending</span><span class="badge bg-warning text-dark"><?php echo $pickupPendingCount; ?></span></div>
              <div class="panel-item"><span>Pengambilan Selesai</span><span class="badge bg-success"><?php echo $pickupCompletedCount; ?></span></div>
              <div class="pt-2 d-flex gap-2">
                <a href="dashboard_user.php?view=ajukan" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-inbox"></i> Lihat Pengajuan</a>
                <a href="dashboard_user.php?view=reimburse" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-file-invoice-dollar"></i> Lihat Reimburse</a>
                <a href="dashboard_user.php?view=pengambilan" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-box-open"></i> Lihat Pengambilan</a>
              </div>
            </div>
          </div>
        </div>
        <div class="dropdown">
          <a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-user-circle fa-lg"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="profile.php"><i class="fa-solid fa-user-pen"></i> Edit Profil</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="../handlers/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
          </ul>
        </div>
      </div>
    </div>
  </nav>

  <div class="container-fluid layout-with-sidebar">
    <div class="row">
      <aside class="col-12 col-md-3 col-lg-2 app-sidebar p-0">
        <div class="sidebar-header">
          <div class="brand"><img src="../img/logo.png" alt="Logo" class="logo"> PT NHM</div>
          <div class="small"><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($user['name']); ?> · User</div>
        </div>
        <nav class="nav flex-column">
          <a href="dashboard_user.php?view=ajukan" class="nav-link <?php echo $view==='ajukan'?'active':''; ?>"><i class="fa-solid fa-boxes-stacked"></i> Ajukan Barang <?php if($reqPendingCount>0){ ?><span class="badge bg-warning text-dark ms-2"><?php echo $reqPendingCount; ?></span><?php } ?></a>
          <a href="dashboard_user.php?view=stok" class="nav-link <?php echo $view==='stok'?'active':''; ?>"><i class="fa-solid fa-warehouse"></i> Stok Barang</a>
          <a href="dashboard_user.php?view=reimburse" class="nav-link <?php echo $view==='reimburse'?'active':''; ?>"><i class="fa-solid fa-file-invoice-dollar"></i> Reimbursement <?php if($reimPendingCount>0){ ?><span class="badge bg-warning text-dark ms-2"><?php echo $reimPendingCount; ?></span><?php } ?></a>
          <a href="dashboard_user.php?view=pengambilan" class="nav-link <?php echo $view==='pengambilan'?'active':''; ?>"><i class="fa-solid fa-box-open"></i> Pengambilan Stok <?php if($pickupPendingCount>0){ ?><span class="badge bg-warning text-dark ms-2"><?php echo $pickupPendingCount; ?></span><?php } ?></a>
        </nav>
      </aside>

```
  <main class="col-12 col-md-9 col-lg-10 p-4">
    <div class="main-header mb-3">
      <h1 class="h3 title"><i class="fa-solid fa-gauge"></i> Dashboard User</h1>
      <?php if (!empty($_GET['msg'])): ?>
        <div class="alert alert-info py-2 my-2"><i class="fa-solid fa-circle-info"></i> <?php echo htmlspecialchars($_GET['msg']); ?></div>
      <?php endif; ?>
    </div>

<?php if ($view==='ajukan'): ?>
<!-- Form Pengajuan Barang -->
<section class="card shadow-sm mb-4">
  <div class="card-body">
    <h2 class="h5 mb-3"><i class="fa-solid fa-boxes-stacked"></i> Form Pengajuan Barang</h2>
    <form method="post" action="../handlers/submit_request.php" enctype="multipart/form-data">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Nama User</label>
          <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" readonly>
        </div>
        <div class="col-md-6">
          <label class="form-label">Departemen</label>
          <input type="text" class="form-control" name="department" placeholder="Tulis departemen (contoh: IT, Finance)" />
        </div>
        <div class="col-md-6">
          <label class="form-label">Barang</label>
          <select class="form-select" name="item_id" required>
          <?php
            try {
              $stmt = $conn->query("SELECT id, name, stock FROM items ORDER BY name");
              $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
              foreach ($items as $row) {
            ?>
            <option value="<?php echo (int)$row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?> (Stok: <?php echo (int)$row['stock']; ?>)</option>
          <?php
              }
            } catch (PDOException $e) {
              // jika gagal ambil items, tampilkan opsi kosong
            }
          ?>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label">Jumlah</label>
          <input type="number" class="form-control" name="qty" min="1" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Catatan</label>
          <input type="text" class="form-control" name="note">
        </div>
        <div class="col-md-6">
          <label class="form-label">Tanggal Pengajuan</label>
          <input type="date" class="form-control" name="request_date">
        </div>
        <div class="col-md-6">
          <label class="form-label">Upload Foto Barang (opsional)</label>
          <input type="file" class="form-control" name="photo" accept=".jpg,.jpeg,.png,.pdf">
        </div>
        <div class="col-12">
          <button class="btn btn-primary" type="submit"><i class="fa-solid fa-paper-plane"></i> Ajukan</button>
        </div>
      </div>
    </form>
  </div>
</section>

<section class="card shadow-sm">
  <div class="card-body">
    <h3 class="h6 mb-3"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Pengajuan Saya</h3>
    <table class="table table-sm table-striped">
      <thead><tr><th>Tanggal</th><th>Barang</th><th>Qty</th><th>Departemen</th><th>Status</th><th>Bukti</th></tr></thead>
      <tbody>
      <?php
        try {
            $stmt = $conn->prepare("SELECT r.created_at, r.request_date, r.department, r.photo_file, i.name AS iname, r.qty, r.status FROM requests r JOIN items i ON i.id = r.item_id WHERE r.user_id = :uid ORDER BY r.id DESC LIMIT 20");
            $stmt->execute([':uid' => $uid]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $r) {
        ?>
        <tr>
          <td><?php echo htmlspecialchars($r['request_date'] ?: ($r['created_at'] ?? '')); ?></td>
          <td><?php echo htmlspecialchars($r['iname']); ?></td>
          <td><?php echo (int)$r['qty']; ?></td>
          <td><?php echo htmlspecialchars($r['department'] ?? ''); ?></td>
          <td>
            <?php if ($r['status']==='approved'): ?>
              <span class="badge bg-success"><i class="fa-solid fa-check"></i> Disetujui</span>
            <?php elseif ($r['status']==='rejected'): ?>
              <span class="badge bg-secondary"><i class="fa-solid fa-xmark"></i> Ditolak</span>
            <?php else: ?>
              <span class="badge bg-warning text-dark"><i class="fa-solid fa-hourglass-half"></i> Pending</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if (!empty($r['photo_file'])): ?>
              <a href="../<?php echo htmlspecialchars($r['photo_file']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-image"></i> Lihat</a>
            <?php else: ?>
              <span class="text-muted">-</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php
            }
        } catch (PDOException $e) {
            // tampilkan nothing jika error
        }
      ?>
      </tbody>
    </table>
  </div>
</section>
<?php endif; ?>

<?php if ($view==='stok'): ?>
<!-- Kode yang sudah ada untuk stok barang -->
<section class="card shadow-sm mb-4">
  <div class="card-body">
    <h2 class="h5 mb-3"><i class="fa-solid fa-warehouse"></i> Stok Barang</h2>
    <table class="table table-striped">
      <thead><tr><th>Barang</th><th>SKU</th><th>Stok</th><th>Status</th></tr></thead>
      <tbody>
      <?php
        try {
          $stmt = $conn->query("SELECT id, name, sku, stock FROM items ORDER BY name");
          $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
          foreach ($items as $row) {
            $status = ($row['stock']>0) ? 'Tersedia' : 'Tidak Tersedia';
      ?>
        <tr>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo htmlspecialchars($row['sku']); ?></td>
          <td><?php echo (int)$row['stock']; ?></td>
          <td>
            <?php if ($row['stock']>0): ?>
              <span class="badge bg-success"><i class="fa-solid fa-check"></i> Tersedia</span>
            <?php else: ?>
              <span class="badge bg-danger"><i class="fa-solid fa-xmark"></i> Tidak Tersedia</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php
          }
        } catch (PDOException $e) {
          // ignore
        }
      ?>
      </tbody>
    </table>
  </div>
</section>
<?php endif; ?>

<?php if ($view==='reimburse'): ?>
<!-- Kode yang sudah ada untuk reimbursement -->
<section class="card shadow-sm">
  <div class="card-body">
    <h2 class="h5 mb-3"><i class="fa-solid fa-file-invoice-dollar"></i> Form Reimbursement</h2>
    <form method="post" action="../handlers/submit_reimbursement.php" enctype="multipart/form-data">
      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Tanggal Reimburse</label>
          <input type="date" class="form-control" name="reimburse_date">
        </div>
        <div class="col-md-6">
          <label class="form-label">Nama Barang / Keperluan</label>
          <input type="text" class="form-control" name="description" placeholder="Contoh: Pembelian ATK / Servis Laptop" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Departemen</label>
          <input type="text" class="form-control" name="department" placeholder="Contoh: Finance / IT / HR" value="<?php echo htmlspecialchars($user['department'] ?? ''); ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Upload Bukti (Foto/Nota)</label>
          <input type="file" class="form-control" name="receipt" accept="image/*,application/pdf">
        </div>

        <div class="col-md-3">
          <label class="form-label">Jumlah</label>
          <input type="number" class="form-control" name="qty" min="1" placeholder="1">
        </div>
        <div class="col-md-3">
          <label class="form-label">Harga Satuan (Rp)</label>
          <input type="number" class="form-control" name="unit_price" step="0.01" min="0" placeholder="0">
        </div>
        <div class="col-md-3">
          <label class="form-label">Total (Rp)</label>
          <input type="number" class="form-control" name="amount" step="0.01" min="0" placeholder="0" readonly>
        </div>

        <div class="col-12">
          <label class="form-label">Catatan</label>
          <textarea class="form-control" name="notes" rows="3" placeholder="Tambahkan detail tambahan jika perlu"></textarea>
        </div>

        <div class="col-12">
          <button class="btn btn-primary" type="submit"><i class="fa-solid fa-upload"></i> Kirim Pengajuan</button>
        </div>
      </div>
    </form>
  </div>
</section>

<section class="card shadow-sm mt-3">
  <div class="card-body">
    <h3 class="h6 mb-3"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Reimbursement Saya</h3>
    <table class="table table-sm table-striped">
      <thead>
        <tr>
          <th>ID Reimburse</th>
          <th>Tanggal</th>
          <th>Nama Barang / Keperluan</th>
          <th>Departemen</th>
          <th>Total (Rp)</th>
          <th>Status</th>
          <th>Bukti</th>
          <th>Catatan</th>
        </tr>
      </thead>
      <tbody>
      <?php
        try {
          // ambil department juga (kolom department harus ada di tabel reimbursements)
          $stmt = $conn->prepare("SELECT id, created_at, description, amount, status, receipt_file, department FROM reimbursements WHERE user_id = :uid ORDER BY id DESC LIMIT 20");
          $stmt->execute([':uid' => $uid]);
          $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
          foreach ($rows as $r) {
        ?>
        <tr>
          <td><?php echo htmlspecialchars($r['id']); ?></td>
          <td><?php echo htmlspecialchars($r['created_at'] ?? ''); ?></td>
          <?php
            $full = $r['description'] ?? '';
            $marker = " — Catatan: ";
            $main = $full; $note = '';
            $pos = strpos($full, $marker);
            if ($pos !== false) { $main = substr($full, 0, $pos); $note = substr($full, $pos + strlen($marker)); }
          ?>
          <td><?php echo htmlspecialchars($main); ?></td>
          <td><?php echo htmlspecialchars($r['department'] ?? '-'); ?></td>
          <td>Rp <?php echo number_format((float)$r['amount'], 0, ',', '.'); ?></td>
          <td>
            <?php if ($r['status']==='approved'): ?>
              <span class="badge bg-success"><i class="fa-solid fa-check"></i> Disetujui</span>
            <?php elseif ($r['status']==='rejected'): ?>
              <span class="badge bg-secondary"><i class="fa-solid fa-xmark"></i> Ditolak</span>
            <?php else: ?>
              <span class="badge bg-warning text-dark"><i class="fa-solid fa-hourglass-half"></i> Pending</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if (!empty($r['receipt_file'])): ?>
              <a href="../<?php echo htmlspecialchars($r['receipt_file']); ?>" target="_blank" class="btn btn-outline-primary btn-sm"><i class="fa-solid fa-file"></i> Lihat</a>
            <?php else: ?>
              <span class="text-muted">-</span>
            <?php endif; ?>
          </td>
          <td><?php echo $note !== '' ? htmlspecialchars($note) : '<span class="text-muted">-</span>'; ?></td>
        </tr>
        <?php
          }
        } catch (PDOException $e) {
          // ignore
        }
      ?>
      </tbody>
    </table>
  </div>
</section>
<?php endif; ?>

<?php if ($view==='pengambilan'): ?>
```

<!-- Form Pengambilan Barang untuk User -->

<section class="card shadow-sm mb-4">
  <div class="card-body">
    <h2 class="h5 mb-3"><i class="fa-solid fa-box-open"></i> Form Pengambilan Barang</h2>

```
<?php if (!empty($_GET['msg'])): ?>
  <div class="alert alert-info py-2 my-2">
    <i class="fa-solid fa-circle-info"></i> <?php echo htmlspecialchars($_GET['msg']); ?>
  </div>
<?php endif; ?>

<form method="post" action="../handlers/submit_pickup.php" enctype="multipart/form-data">
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Nama User</label>
      <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" readonly>
    </div>
    <div class="col-md-6">
      <label class="form-label">Departemen</label>
      <input type="text" class="form-control" name="department" value="<?php echo htmlspecialchars($user['department'] ?? ''); ?>" placeholder="Tulis departemen (contoh: IT, Finance)" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Barang yang Diambil</label>
      <select class="form-select" name="item_id" required>
        <option value="">Pilih Barang</option>
        <?php
          try {
            $stmt = $conn->query("SELECT id, name, stock FROM items WHERE stock > 0 ORDER BY name");
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($items as $row) {
        ?>
        <option value="<?php echo (int)$row['id']; ?>">
          <?php echo htmlspecialchars($row['name']); ?> (Stok: <?php echo (int)$row['stock']; ?>)
        </option>
        <?php
            }
          } catch (PDOException $e) {
            echo '<option value="">Error loading items</option>';
          }
        ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Jumlah</label>
      <input type="number" class="form-control" name="qty" min="1" required>
    </div>
    <div class="col-md-3">
      <label class="form-label">Tujuan Pengambilan</label>
      <input type="text" class="form-control" name="purpose" placeholder="Contoh: Project X, Maintenance" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Tanggal Pengambilan</label>
      <input type="date" class="form-control" name="pickup_date" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Upload Bukti Pengambilan (opsional)</label>
      <input type="file" class="form-control" name="proof" accept=".jpg,.jpeg,.png,.pdf">
    </div>
    <div class="col-12">
      <label class="form-label">Catatan Tambahan</label>
      <textarea class="form-control" name="notes" rows="2" placeholder="Tambahkan catatan jika diperlukan"></textarea>
    </div>
    <div class="col-12">
      <button class="btn btn-primary" type="submit">
        <i class="fa-solid fa-paper-plane"></i> Ajukan Pengambilan
      </button>
    </div>
  </div>
</form>
```

  </div>
</section>

<!-- Riwayat Pengambilan User -->

<section class="card shadow-sm">
  <div class="card-body">
    <h3 class="h6 mb-3"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat Pengambilan Barang Saya</h3>

```
<?php
try {
    $stmt = $conn->prepare("
        SELECT 
            it.taking_date,
            it.purpose,
            it.quantity,
            it.status,
            it.proof_file,
            it.notes,
            it.approved_at,
            i.name AS item_name,
            admin.name as approved_by_name
        FROM item_takings it
        JOIN items i ON i.id = it.item_id
        LEFT JOIN users admin ON admin.id = it.approved_by
        WHERE it.user_id = :uid
        ORDER BY it.created_at DESC
        LIMIT 20
    ");
    $user_id = (int)$user['id'];
    $stmt->execute([':uid' => $user_id]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="table-responsive">
  <table class="table table-sm table-striped">
    <thead>
      <tr>
        <th>Tanggal</th>
        <th>Barang</th>
        <th>Qty</th>
        <th>Tujuan</th>
        <th>Status</th>
        <th>Disetujui Oleh</th>
        <th>Waktu Approve</th>
        <th>Bukti</th>
        <th>Catatan</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($rows) > 0): ?>
        <?php foreach ($rows as $r): ?>
        <tr>
          <td><?php echo htmlspecialchars($r['taking_date'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($r['item_name']); ?></td>
          <td><?php echo (int)$r['quantity']; ?></td>
          <td><?php echo htmlspecialchars($r['purpose'] ?? ''); ?></td>
          <td>
            <?php if ($r['status'] === 'approved'): ?>
              <span class="badge bg-success">
                <i class="fa-solid fa-check"></i> Disetujui
              </span>
            <?php elseif ($r['status'] === 'rejected'): ?>
              <span class="badge bg-danger">
                <i class="fa-solid fa-xmark"></i> Ditolak
              </span>
            <?php else: ?>
              <span class="badge bg-warning text-dark">
                <i class="fa-solid fa-clock"></i> Pending
              </span>
            <?php endif; ?>
          </td>
          <td><?php echo $r['approved_by_name'] ? htmlspecialchars($r['approved_by_name']) : '<span class="text-muted">-</span>'; ?></td>
          <td><?php echo $r['approved_at'] ? htmlspecialchars($r['approved_at']) : '<span class="text-muted">-</span>'; ?></td>
          <td>
            <?php if (!empty($r['proof_file'])): ?>
              <a href="../<?php echo htmlspecialchars($r['proof_file']); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-image"></i> Lihat
              </a>
            <?php else: ?>
              <span class="text-muted">-</span>
            <?php endif; ?>
          </td>
          <td><?php echo !empty($r['notes']) ? htmlspecialchars($r['notes']) : '<span class="text-muted">-</span>'; ?></td>
        </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr>
          <td colspan="9" class="text-center text-muted py-3">
            <i class="fa-solid fa-inbox"></i> Belum ada riwayat pengambilan barang
          </td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php } catch (PDOException $e) { ?>
  <div class="alert alert-danger">
    <i class="fa-solid fa-triangle-exclamation"></i> Error loading data: <?php echo htmlspecialchars($e->getMessage()); ?>
  </div>
<?php } ?>
```

  </div>
</section>
<?php endif; ?>

  <footer class="text-center text-muted small py-3">© <?php echo date('Y'); ?> PT NHM</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/main.js"></script>
</body>
</html>
</content>
