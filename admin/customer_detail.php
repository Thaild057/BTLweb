<?php
require_once 'auth_check.php';
require_once '../connect.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: customers.php'); exit; }

// Lấy thông tin user
$user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$user->execute([$id]);
$user = $user->fetch();
if (!$user) { die('<p style="padding:40px;font-family:sans-serif;">Không tìm thấy khách hàng.</p>'); }

// Xử lý cập nhật thông tin
$msg = $msg_type = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_info') {
    $fn   = trim($_POST['full_name'] ?? '');
    $ph   = trim($_POST['phone']     ?? '');
    $addr = trim($_POST['address']   ?? '');
    $role = in_array($_POST['role'], ['USER','ADMIN']) ? $_POST['role'] : 'USER';

    if ($fn === '') {
        $msg = 'Họ tên không được để trống!'; $msg_type = 'danger';
    } else {
        $pdo->prepare("UPDATE users SET full_name=?,phone=?,address=?,role=? WHERE id=?")
            ->execute([$fn,$ph,$addr,$role,$id]);
        $msg = 'Cập nhật thành công!'; $msg_type = 'success';
        // Reload user
        $user['full_name'] = $fn; $user['phone'] = $ph;
        $user['address'] = $addr; $user['role'] = $role;
    }
}

// Lịch sử đơn hàng (có phân trang)
$oPage  = max(1,(int)($_GET['opage']??1));
$oLimit = 5; $oOffset = ($oPage-1)*$oLimit;
$oTotal = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id=?");
$oTotal->execute([$id]); $oTotal = (int)$oTotal->fetchColumn();
$oPages = max(1, ceil($oTotal/$oLimit));

$orders = $pdo->prepare(
  "SELECT o.*, p.payment_method, p.status AS pay_status
   FROM orders o
   LEFT JOIN payments p ON p.order_id = o.id
   WHERE o.user_id = ?
   ORDER BY o.order_date DESC
   LIMIT $oLimit OFFSET $oOffset"
);
$orders->execute([$id]);
$orders = $orders->fetchAll();

// Thống kê nhanh
$spent = $pdo->prepare("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE user_id=?");
$spent->execute([$id]); $spent = (float)$spent->fetchColumn();

$statusColor = ['PENDING'=>'#f39c12','PROCESSING'=>'#3498db','SHIPPED'=>'#9b59b6','DELIVERED'=>'#27ae60','CANCELLED'=>'#e74c3c'];
$statusLabel = ['PENDING'=>'Chờ xử lý','PROCESSING'=>'Đang xử lý','SHIPPED'=>'Đang giao','DELIVERED'=>'Đã giao','CANCELLED'=>'Đã hủy'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Chi tiết Khách hàng #<?= $id ?> | Admin LVT</title>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--primary:#111;--accent:#8C907E;--sidebar-w:240px;}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Be Vietnam Pro',sans-serif;background:#f4f4f2;display:flex;min-height:100vh;color:#333;}
.sidebar{width:var(--sidebar-w);background:var(--primary);color:#fff;display:flex;flex-direction:column;flex-shrink:0;position:fixed;top:0;left:0;height:100vh;z-index:100;}
.sidebar-brand{padding:24px 20px;border-bottom:1px solid rgba(255,255,255,.08);font-size:.9rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;}
.sidebar-brand span{color:var(--accent);}
.sidebar-nav{padding:16px 0;flex:1;}
.nav-label{font-size:.65rem;letter-spacing:2px;color:rgba(255,255,255,.3);padding:12px 20px 6px;text-transform:uppercase;}
.nav-item a{display:flex;align-items:center;gap:10px;padding:10px 20px;color:rgba(255,255,255,.6);text-decoration:none;font-size:.85rem;transition:all .2s;}
.nav-item a:hover,.nav-item a.active{background:rgba(255,255,255,.08);color:#fff;border-left:3px solid var(--accent);}
.sidebar-footer{padding:16px 20px;border-top:1px solid rgba(255,255,255,.08);font-size:.78rem;color:rgba(255,255,255,.4);}
.sidebar-footer a{color:var(--accent);text-decoration:none;}
.main{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-width:0;}
.topbar{background:#fff;padding:14px 28px;border-bottom:1px solid #e8e8e8;display:flex;align-items:center;gap:12px;}
.topbar a{color:#888;text-decoration:none;font-size:.82rem;} .topbar a:hover{color:#111;}
.topbar .sep{color:#ccc;}
.topbar h1{font-size:.95rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;}
.content{padding:24px 28px;}
.alert{padding:11px 16px;border-radius:2px;margin-bottom:20px;font-size:.84rem;border-left:3px solid;}
.alert-success{background:#f0fdf4;border-color:#27ae60;color:#1e8449;}
.alert-danger{background:#fef0ee;border-color:#e74c3c;color:#c0392b;}
.grid2{display:grid;grid-template-columns:1fr 1.4fr;gap:20px;align-items:start;}
.card{background:#fff;padding:24px;}
.card-title{font-size:.78rem;text-transform:uppercase;letter-spacing:2px;color:#999;margin-bottom:18px;padding-bottom:10px;border-bottom:1px solid #f0f0f0;font-weight:600;}
.avatar-lg{width:64px;height:64px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1.5rem;margin-bottom:14px;}
.badge{display:inline-block;padding:3px 10px;font-size:.68rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;border-radius:20px;}
.badge-admin{background:#111;color:#fff;} .badge-user{background:#e8e8e8;color:#555;}
.info-row{display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f5f5f5;font-size:.84rem;}
.info-row .label{color:#888;font-size:.78rem;}
.stat-mini{text-align:center;padding:14px;background:#f9f9f7;}
.stat-mini .v{font-size:1.4rem;font-weight:700;color:#111;}
.stat-mini .l{font-size:.68rem;text-transform:uppercase;letter-spacing:1.5px;color:#999;margin-top:3px;}
.stats-3{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:18px;}
/* Form edit */
.form-group{margin-bottom:16px;}
.form-label{display:block;font-size:.72rem;text-transform:uppercase;letter-spacing:1.3px;color:#666;margin-bottom:6px;font-weight:600;}
.form-control{width:100%;border:1.5px solid #e0e0e0;padding:10px 13px;font-size:.88rem;font-family:inherit;outline:none;transition:border-color .2s;background:#fafafa;}
.form-control:focus{border-color:#111;background:#fff;}
.btn{display:inline-flex;align-items:center;padding:9px 18px;font-size:.8rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;border:none;cursor:pointer;font-family:inherit;text-decoration:none;transition:background .2s;}
.btn-dark{background:var(--primary);color:#fff;} .btn-dark:hover{background:var(--accent);}
.btn-outline{background:#fff;border:1.5px solid #ddd;color:#555;} .btn-outline:hover{border-color:#111;color:#111;}
.btn-sm{padding:5px 12px;font-size:.75rem;}
/* Orders table */
.orders-table{width:100%;border-collapse:collapse;margin-top:4px;}
.orders-table thead th{background:#111;color:#fff;padding:9px 12px;font-size:.7rem;text-transform:uppercase;letter-spacing:1.3px;text-align:left;}
.orders-table tbody td{padding:11px 12px;font-size:.83rem;border-bottom:1px solid #f2f2f2;vertical-align:middle;}
.orders-table tbody tr:hover{background:#fafafa;}
.status-dot{display:inline-block;width:8px;height:8px;border-radius:50%;margin-right:5px;}
.page-links{display:flex;gap:5px;margin-top:12px;justify-content:center;}
.page-links a,.page-links span{padding:4px 10px;border:1.5px solid #ddd;font-size:.78rem;text-decoration:none;color:#555;transition:all .2s;}
.page-links a:hover{border-color:#111;color:#111;}
.page-links .cur{background:#111;color:#fff;border-color:#111;}
@media(max-width:860px){.grid2{grid-template-columns:1fr;}}
</style>
</head>
<body>

<aside class="sidebar">
  <div class="sidebar-brand">LVT <span>Admin</span></div>
  <nav class="sidebar-nav">
    <div class="nav-label">Tổng quan</div>
    <div class="nav-item"><a href="dashboard.php">&#9632; Dashboard</a></div>
    <div class="nav-label">Quản lý</div>
    <div class="nav-item"><a href="customers.php" class="active">&#9632; Khách hàng</a></div>
    <div class="nav-item"><a href="#">&#9632; Sản phẩm</a></div>
    <div class="nav-item"><a href="#">&#9632; Đơn hàng</a></div>
  </nav>
  <div class="sidebar-footer">
    <a href="../logout.php">Đăng xuất</a>
  </div>
</aside>

<main class="main">
  <div class="topbar">
    <a href="customers.php">&#8592; Khách hàng</a>
    <span class="sep">/</span>
    <h1><?= htmlspecialchars($user['full_name']) ?></h1>
  </div>
  <div class="content">

    <?php if($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="grid2">

      <!-- Cột trái: Profile + Form chỉnh sửa -->
      <div>
        <div class="card" style="margin-bottom:18px;">
          <div class="card-title">Thông tin tài khoản</div>
          <div class="avatar-lg"><?= mb_strtoupper(mb_substr($user['full_name'],0,1)) ?></div>
          <div style="margin-bottom:12px;">
            <strong style="font-size:1.05rem;"><?= htmlspecialchars($user['full_name']) ?></strong><br>
            <span class="badge badge-<?= strtolower($user['role']) ?>" style="margin-top:5px;display:inline-block;">
              <?= $user['role']==='ADMIN' ? 'Admin' : 'Khách hàng' ?>
            </span>
          </div>
          <div class="info-row"><span class="label">Username</span><span>@<?= htmlspecialchars($user['username']) ?></span></div>
          <div class="info-row"><span class="label">Email</span><span><?= htmlspecialchars($user['email']) ?></span></div>
          <div class="info-row"><span class="label">Điện thoại</span><span><?= htmlspecialchars($user['phone'] ?? '—') ?></span></div>
          <div class="info-row"><span class="label">Ngày đăng ký</span><span><?= date('d/m/Y H:i', strtotime($user['created_at'])) ?></span></div>
          <div class="info-row" style="border:none;"><span class="label">Địa chỉ</span><span style="max-width:60%;text-align:right;word-break:break-word;"><?= htmlspecialchars($user['address'] ?? '—') ?></span></div>
        </div>

        <!-- Form chỉnh sửa -->
        <div class="card">
          <div class="card-title">Chỉnh sửa thông tin</div>
          <form method="POST" action="">
            <input type="hidden" name="action" value="update_info">
            <div class="form-group">
              <label class="form-label">Họ và tên</label>
              <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label">Số điện thoại</label>
              <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
            </div>
            <div class="form-group">
              <label class="form-label">Địa chỉ</label>
              <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
              <label class="form-label">Vai trò</label>
              <select name="role" class="form-control">
                <option value="USER"  <?= $user['role']==='USER'  ? 'selected':'' ?>>Khách hàng (USER)</option>
                <option value="ADMIN" <?= $user['role']==='ADMIN' ? 'selected':'' ?>>Quản trị viên (ADMIN)</option>
              </select>
            </div>
            <button type="submit" class="btn btn-dark">Lưu thay đổi</button>
          </form>
        </div>
      </div>

      <!-- Cột phải: Thống kê + Lịch sử đơn hàng -->
      <div>
        <div class="card" style="margin-bottom:18px;">
          <div class="card-title">Thống kê mua sắm</div>
          <div class="stats-3">
            <div class="stat-mini"><div class="v"><?= $oTotal ?></div><div class="l">Đơn hàng</div></div>
            <div class="stat-mini"><div class="v"><?= number_format($spent/1000,0,',','.') ?>K</div><div class="l">Tổng chi tiêu</div></div>
            <div class="stat-mini">
              <?php
              $comp = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id=? AND status='DELIVERED'");
              $comp->execute([$id]); $comp = (int)$comp->fetchColumn();
              ?><div class="v"><?= $comp ?></div><div class="l">Hoàn thành</div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-title">Lịch sử đơn hàng (<?= $oTotal ?>)</div>
          <?php if(empty($orders)): ?>
            <p style="color:#aaa;font-size:.85rem;text-align:center;padding:20px 0;">Chưa có đơn hàng nào.</p>
          <?php else: ?>
          <table class="orders-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Ngày đặt</th>
                <th>Trạng thái</th>
                <th>Thanh toán</th>
                <th>Tổng tiền</th>
                <th>Chi tiết</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach($orders as $o): 
              $sc = $statusColor[$o['status']] ?? '#999';
              $sl = $statusLabel[$o['status']] ?? $o['status'];
            ?>
              <tr>
                <td style="color:#aaa;font-size:.78rem;">#<?= $o['id'] ?></td>
                <td><?= date('d/m/Y', strtotime($o['order_date'])) ?></td>
                <td>
                  <span class="status-dot" style="background:<?= $sc ?>"></span>
                  <span style="font-size:.8rem;"><?= $sl ?></span>
                </td>
                <td style="font-size:.78rem;color:#888;"><?= htmlspecialchars($o['payment_method'] ?? 'COD') ?></td>
                <td style="font-weight:600;"><?= number_format($o['total_amount'],0,',','.') ?>đ</td>
                <td>
                  <button class="btn btn-outline btn-sm"
                    onclick="loadOrderDetail(<?= $o['id'] ?>)">Xem</button>
                </td>
              </tr>
              <!-- Detail row (ẩn mặc định) -->
              <tr id="detail-<?= $o['id'] ?>" style="display:none;">
                <td colspan="6" style="background:#f9f9f7;padding:12px 16px;">
                  <div id="detail-content-<?= $o['id'] ?>" style="font-size:.82rem;color:#555;">
                    <em>Đang tải...</em>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
          <!-- Phân trang đơn hàng -->
          <?php if($oPages > 1): ?>
          <div class="page-links">
            <?php for($p=1;$p<=$oPages;$p++): ?>
              <?php if($p===$oPage): ?>
                <span class="cur"><?= $p ?></span>
              <?php else: ?>
                <a href="?id=<?= $id ?>&opage=<?= $p ?>"><?= $p ?></a>
              <?php endif; ?>
            <?php endfor; ?>
          </div>
          <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>

    </div><!-- /grid2 -->
  </div><!-- /content -->
</main>

<script>
// Toggle chi tiết đơn hàng (AJAX inline)
const loadedOrders = {};
function loadOrderDetail(orderId) {
  const row = document.getElementById('detail-' + orderId);
  const content = document.getElementById('detail-content-' + orderId);
  if (row.style.display === 'table-row') { row.style.display = 'none'; return; }
  row.style.display = 'table-row';
  if (loadedOrders[orderId]) return;
  fetch('order_items_ajax.php?order_id=' + orderId)
    .then(r => r.text())
    .then(html => { content.innerHTML = html; loadedOrders[orderId] = true; })
    .catch(() => { content.innerHTML = '<span style="color:#e74c3c;">Không thể tải dữ liệu.</span>'; });
}
</script>
</body>
</html>
