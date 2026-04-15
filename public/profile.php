<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_login();
$user = current_user();
if (!$user) { header('Location: ./'); exit; }
$conn = get_db_connection();

// Siapkan angka notifikasi sesuai role
$notifTotal = 0;
$role = $user['role_name'];
if ($role === 'admin_utama') {
  $pendingReqCount = 0; $pendingReimbCount = 0;
  if ($res=$conn->query("SELECT COUNT(*) c FROM requests WHERE status='pending'")) { $row=$res->fetch(PDO::FETCH_ASSOC); $pendingReqCount=(int)$row['c']; }
  if ($res=$conn->query("SELECT COUNT(*) c FROM reimbursements WHERE status='pending'")) { $row=$res->fetch(PDO::FETCH_ASSOC); $pendingReimbCount=(int)$row['c']; }
  $notifTotal = $pendingReqCount + $pendingReimbCount;
} elseif ($role === 'user') {
  $uid = (int)$user['id'];
  $reqPendingCount=0; $reqApprovedCount=0; $reqRejectedCount=0; $reimPendingCount=0; $reimApprovedCount=0; $reimRejectedCount=0;
  if ($res=$conn->query("SELECT COUNT(*) c FROM requests WHERE user_id=$uid AND status='pending'")) { $row=$res->fetch(PDO::FETCH_ASSOC); $reqPendingCount=(int)$row['c']; }
  if ($res=$conn->query("SELECT COUNT(*) c FROM requests WHERE user_id=$uid AND status='approved'")) { $row=$res->fetch(PDO::FETCH_ASSOC); $reqApprovedCount=(int)$row['c']; }
  if ($res=$conn->query("SELECT COUNT(*) c FROM requests WHERE user_id=$uid AND status='rejected'")) { $row=$res->fetch(PDO::FETCH_ASSOC); $reqRejectedCount=(int)$row['c']; }
  if ($res=$conn->query("SELECT COUNT(*) c FROM reimbursements WHERE user_id=$uid AND status='pending'")) { $row=$res->fetch(PDO::FETCH_ASSOC); $reimPendingCount=(int)$row['c']; }
  if ($res=$conn->query("SELECT COUNT(*) c FROM reimbursements WHERE user_id=$uid AND status='approved'")) { $row=$res->fetch(PDO::FETCH_ASSOC); $reimApprovedCount=(int)$row['c']; }
  if ($res=$conn->query("SELECT COUNT(*) c FROM reimbursements WHERE user_id=$uid AND status='rejected'")) { $row=$res->fetch(PDO::FETCH_ASSOC); $reimRejectedCount=(int)$row['c']; }
  $notifTotal = $reqPendingCount + $reimPendingCount + $reqApprovedCount + $reqRejectedCount + $reimApprovedCount + $reimRejectedCount;
} elseif ($role === 'atasan') {
  $pendingReqCount = 0; $pendingReimbCount = 0;
  if ($res=$conn->query("SELECT COUNT(*) c FROM requests WHERE status='pending'")) { $row=$res->fetch(PDO::FETCH_ASSOC); $pendingReqCount=(int)$row['c']; }
  if ($res=$conn->query("SELECT COUNT(*) c FROM reimbursements WHERE status='pending'")) { $row=$res->fetch(PDO::FETCH_ASSOC); $pendingReimbCount=(int)$row['c']; }
  $notifTotal = $pendingReqCount + $pendingReimbCount;
} elseif ($role === 'admin_stok') {
  $lowStockCount = 0;
  if ($res=$conn->query("SELECT COUNT(*) c FROM items WHERE stock<=0")) { $row=$res->fetch(PDO::FETCH_ASSOC); $lowStockCount=(int)$row['c']; }
  $notifTotal = $lowStockCount;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Profil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="assets/styles.css" rel="stylesheet" />
</head>
<body>
  <!-- NAVBAR -->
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
              <?php if ($role==='admin_utama'): ?>
                <div class="panel-item"><span>Pengajuan Pending</span><span class="badge bg-warning text-dark"><?php echo $pendingReqCount; ?></span></div>
                <div class="panel-item"><span>Reimbursement Pending</span><span class="badge bg-warning text-dark"><?php echo $pendingReimbCount; ?></span></div>
                <div class="pt-2 d-flex gap-2">
                  <a href="dashboard_admin.php?view=pengajuan" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-inbox"></i> Lihat Pengajuan</a>
                  <a href="dashboard_admin.php?view=reimbursement" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-file-invoice-dollar"></i> Lihat Reimbursement</a>
                </div>
              <?php elseif ($role==='user'): ?>
                <div class="panel-item"><span>Pengajuan Pending</span><span class="badge bg-warning text-dark"><?php echo $reqPendingCount; ?></span></div>
                <div class="panel-item"><span>Reimb Pending</span><span class="badge bg-warning text-dark"><?php echo $reimPendingCount; ?></span></div>
                <div class="pt-2 d-flex gap-2">
                  <a href="dashboard_user.php?view=ajukan" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-inbox"></i> Lihat Pengajuan</a>
                  <a href="dashboard_user.php?view=reimburse" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-file-invoice-dollar"></i> Lihat Reimburse</a>
                </div>
              <?php elseif ($role==='atasan'): ?>
                <div class="panel-item"><span>Pengajuan Pending</span><span class="badge bg-warning text-dark"><?php echo $pendingReqCount; ?></span></div>
                <div class="panel-item"><span>Reimbursement Pending</span><span class="badge bg-warning text-dark"><?php echo $pendingReimbCount; ?></span></div>
                <div class="pt-2 d-flex gap-2">
                  <a href="dashboard_boss.php?view=riwayat_pengajuan" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-list"></i> Lihat Pengajuan</a>
                  <a href="dashboard_boss.php?view=riwayat_pembelian" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-receipt"></i> Lihat Pembelian</a>
                </div>
              <?php else: ?>
                <div class="panel-item"><span>Barang stok kosong</span><span class="badge bg-warning text-dark"><?php echo $lowStockCount ?? 0; ?></span></div>
                <div class="pt-2 d-flex gap-2">
                  <a href="dashboard_stock.php?view=stok" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-warehouse"></i> Lihat Stok</a>
                </div>
              <?php endif; ?>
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

  <!-- LAYOUT DENGAN SIDEBAR -->
  <div class="container-fluid layout-with-sidebar">
    <div class="row">
      <aside class="col-12 col-md-3 col-lg-2 app-sidebar p-0">
        <div class="sidebar-header">
          <div class="brand"><img src="../img/logo.png" alt="Logo" class="logo"> PT NHM</div>
          <div class="small"><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($user['name']); ?> · <?php echo htmlspecialchars($role); ?></div>
        </div>
        <nav class="nav flex-column">
          <?php if ($role==='admin_utama'): ?>
            <a href="dashboard_admin.php?view=pengajuan" class="nav-link"><i class="fa-solid fa-inbox"></i> Pengajuan Pending</a>
            <a href="dashboard_admin.php?view=supplier" class="nav-link"><i class="fa-solid fa-address-card"></i> Supplier</a>
            <a href="dashboard_admin.php?view=pembelian" class="nav-link"><i class="fa-solid fa-cart-shopping"></i> Pembelian</a>
            <a href="dashboard_admin.php?view=reimbursement" class="nav-link"><i class="fa-solid fa-file-invoice-dollar"></i> Reimbursement</a>
            <a href="dashboard_admin.php?view=adjust" class="nav-link"><i class="fa-solid fa-arrows-rotate"></i> Penyesuaian Stok</a>
            <a href="dashboard_admin.php?view=grafik" class="nav-link"><i class="fa-solid fa-chart-line"></i> Grafik</a>
            <a href="dashboard_admin.php?view=master" class="nav-link"><i class="fa-solid fa-database"></i> Master Data</a>
          <?php elseif ($role==='user'): ?>
            <a href="dashboard_user.php?view=ajukan" class="nav-link"><i class="fa-solid fa-boxes-stacked"></i> Ajukan Barang</a>
            <a href="dashboard_user.php?view=stok" class="nav-link"><i class="fa-solid fa-warehouse"></i> Stok Barang</a>
            <a href="dashboard_user.php?view=reimburse" class="nav-link"><i class="fa-solid fa-file-invoice-dollar"></i> Reimbursement</a>
          <?php elseif ($role==='atasan'): ?>
            <a href="dashboard_boss.php?view=pemasukan" class="nav-link"><i class="fa-solid fa-arrow-down"></i> Dashboard Pemasukan</a>
            <a href="dashboard_boss.php?view=pengeluaran" class="nav-link"><i class="fa-solid fa-arrow-up"></i> Dashboard Pengeluaran</a>
            <a href="dashboard_boss.php?view=riwayat_pembelian" class="nav-link"><i class="fa-solid fa-receipt"></i> Riwayat Pembelian</a>
            <a href="dashboard_boss.php?view=riwayat_pengajuan" class="nav-link"><i class="fa-solid fa-list"></i> Riwayat Pengajuan</a>
          <?php else: ?>
            <a href="dashboard_stock.php?view=stok" class="nav-link"><i class="fa-solid fa-warehouse"></i> Stok Barang</a>
            <a href="dashboard_stock.php?view=adjust" class="nav-link"><i class="fa-solid fa-arrows-rotate"></i> Penyesuaian Stok</a>
          <?php endif; ?>
            
        </nav>
      </aside>

      <main class="col-12 col-md-9 col-lg-10 p-4">
        <div class="main-header">
          <h1 class="h3 title"><i class="fa-solid fa-user-pen"></i> Edit Profil</h1>
        </div>
        <section class="card shadow-sm">
          <div class="card-body">
            <div class="row g-4">
              <div class="col-12 col-lg-6">
                <h2 class="h6 mb-3">Informasi Akun</h2>
                <div class="mb-3">
                  <label class="form-label">Nama</label>
                  <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" disabled>
                </div>
                <div class="mb-3">
                  <label class="form-label">Role</label>
                  <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['role_name']); ?>" disabled>
                </div>
                <a href="index.php" class="btn btn-primary"><i class="fa-solid fa-house"></i> Kembali</a>
              </div>

              <div class="col-12 col-lg-6">
                <h2 class="h6 mb-3">Ganti Password</h2>
                <?php if (!empty($_SESSION['success'])) { echo '<div class="alert alert-success py-2">'.$_SESSION['success'].'</div>'; unset($_SESSION['success']); } ?>
                <?php if (!empty($_SESSION['error'])) { echo '<div class="alert alert-danger py-2">'.$_SESSION['error'].'</div>'; unset($_SESSION['error']); } ?>
                <form method="post" action="../handlers/change_password.php" autocomplete="off">
                  <div class="mb-3">
                    <label class="form-label">Password Saat Ini</label>
                    <div class="input-group">
                      <input type="password" class="form-control" name="current_password" required>
                      <button class="btn btn-outline-secondary" type="button" data-toggle-password>
                        <i class="fa-regular fa-eye"></i>
                      </button>
                    </div>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <div class="input-group">
                      <input type="password" class="form-control" name="new_password" minlength="6" required>
                      <button class="btn btn-outline-secondary" type="button" data-toggle-password>
                        <i class="fa-regular fa-eye"></i>
                      </button>
                    </div>
                    <div class="form-text">Minimal 6 karakter.</div>
                  </div>
                  <div class="mb-3">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <div class="input-group">
                      <input type="password" class="form-control" name="confirm_password" minlength="6" required>
                      <button class="btn btn-outline-secondary" type="button" data-toggle-password>
                        <i class="fa-regular fa-eye"></i>
                      </button>
                    </div>
                  </div>
                  <button class="btn btn-primary" type="submit"><i class="fa-solid fa-key"></i> Simpan Password Baru</button>
                </form>
              </div>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>

  <footer class="text-center text-muted small py-3">© <?php echo date('Y'); ?> PT NHM</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/main.js"></script>
</body>
</html>