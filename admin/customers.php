<?php
require_once 'auth_check.php';
require_once '../connect.php';

// ── Xử lý các action POST ──────────────────────────────
$msg = $msg_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $uid    = (int)($_POST['user_id'] ?? 0);

    if ($action === 'change_role' && $uid) {
        $new_role = $_POST['new_role'] === 'ADMIN' ? 'ADMIN' : 'USER';
        // Không cho đổi role của chính mình
        if ($uid === (int)$_SESSION['admin_id']) {
            $msg = 'Không thể thay đổi role của chính bạn!';
            $msg_type = 'danger';
        } else {
            $st = $pdo->prepare("UPDATE users SET role=? WHERE id=?");
            $st->execute([$new_role, $uid]);
            $msg = 'Đã cập nhật vai trò thành công!';
            $msg_type = 'success';
        }
    }

    if ($action === 'delete' && $uid) {
        if ($uid === (int)$_SESSION['admin_id']) {
            $msg = 'Không thể xóa tài khoản đang đăng nhập!';
            $msg_type = 'danger';
        } else {
            $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$uid]);
            $msg = 'Đã xóa khách hàng!';
            $msg_type = 'success';
        }
    }

    if ($action === 'add_customer') {
        $add_errors = [];
        $fn  = trim($_POST['add_full_name'] ?? '');
        $em  = trim($_POST['add_email'] ?? '');
        $un  = trim($_POST['add_username'] ?? '');
        $pw  = $_POST['add_password'] ?? '';
        $ph  = trim($_POST['add_phone'] ?? '');
        $ad  = trim($_POST['add_address'] ?? '');

        if (!$fn)  $add_errors[] = 'Họ tên không được để trống.';
        if (!filter_var($em, FILTER_VALIDATE_EMAIL)) $add_errors[] = 'Email không hợp lệ.';
        if (!$un)  $add_errors[] = 'Tên đăng nhập không được để trống.';
        if (strlen($pw) < 6) $add_errors[] = 'Mật khẩu phải từ 6 ký tự trở lên.';

        if (!$add_errors) {
            $chk = $pdo->prepare('SELECT id FROM users WHERE email = ?');
            $chk->execute([$em]);
            if ($chk->fetch()) $add_errors[] = 'Email này đã được sử dụng.';
        }
        if (!$add_errors) {
            $chk2 = $pdo->prepare('SELECT id FROM users WHERE username = ?');
            $chk2->execute([$un]);
            if ($chk2->fetch()) $add_errors[] = 'Tên đăng nhập này đã tồn tại.';
        }

        if (!$add_errors) {
            $hashed = password_hash($pw, PASSWORD_BCRYPT);
            $pdo->prepare('INSERT INTO users (full_name,email,username,password,phone,address,role) VALUES (?,?,?,?,?,?,"USER")')
                ->execute([$fn, $em, $un, $hashed, $ph, $ad]);
            $msg = 'Đã thêm khách hàng <strong>' . htmlspecialchars($fn) . '</strong> thành công!';
            $msg_type = 'success';
        } else {
            $msg = implode(' | ', $add_errors);
            $msg_type = 'danger';
            // Giữ lại dữ liệu đã nhập để mở lại modal
            $reopen_add = true;
            $add_old = $_POST;
        }
    }
}

// ── Tìm kiếm & lọc ────────────────────────────────────
$search = trim($_GET['search'] ?? '');
$role   = $_GET['role'] ?? '';
$page   = max(1, (int)($_GET['page'] ?? 1));
$limit  = 10;
$offset = ($page - 1) * $limit;

$where = ['1=1'];
$params = [];

if ($search !== '') {
    $where[] = '(u.full_name LIKE ? OR u.email LIKE ? OR u.username LIKE ?)';
    $s = "%$search%";
    $params = array_merge($params, [$s, $s, $s]);
}
if (in_array($role, ['USER', 'ADMIN'])) {
    $where[] = 'u.role = ?';
    $params[] = $role;
}

$whereSQL = implode(' AND ', $where);

// Tổng số dòng (đếm)
$countSt = $pdo->prepare("SELECT COUNT(*) FROM users u WHERE $whereSQL");
$countSt->execute($params);
$total = (int)$countSt->fetchColumn();
$totalPages = max(1, ceil($total / $limit));

// Lấy danh sách + số đơn hàng của từng user
$sql = "SELECT u.*,
        COUNT(DISTINCT o.id) AS order_count,
        COALESCE(SUM(o.total_amount),0) AS total_spent
        FROM users u
        LEFT JOIN orders o ON o.user_id = u.id
        WHERE $whereSQL
        GROUP BY u.id
        ORDER BY u.id DESC
        LIMIT $limit OFFSET $offset";
$st = $pdo->prepare($sql);
$st->execute($params);
$users = $st->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Quản lý Khách hàng | Admin LVT</title>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--primary:#111;--accent:#8C907E;--sidebar-w:240px;--danger:#e74c3c;--success:#27ae60;--warning:#f39c12;}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Be Vietnam Pro',sans-serif;background:#f4f4f2;display:flex;min-height:100vh;color:#333;}

/* Sidebar */
.sidebar{width:var(--sidebar-w);background:var(--primary);color:#fff;display:flex;flex-direction:column;flex-shrink:0;position:fixed;top:0;left:0;height:100vh;overflow-y:auto;z-index:100;}
.sidebar-brand{padding:24px 20px;border-bottom:1px solid rgba(255,255,255,.08);font-size:.9rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;}
.sidebar-brand span{color:var(--accent);}
.sidebar-nav{padding:16px 0;flex:1;}
.nav-label{font-size:.65rem;letter-spacing:2px;color:rgba(255,255,255,.3);padding:12px 20px 6px;text-transform:uppercase;}
.nav-item a{display:flex;align-items:center;gap:10px;padding:10px 20px;color:rgba(255,255,255,.6);text-decoration:none;font-size:.85rem;transition:all .2s;}
.nav-item a:hover,.nav-item a.active{background:rgba(255,255,255,.08);color:#fff;}
.nav-item a.active{border-left:3px solid var(--accent);}
.sidebar-footer{padding:16px 20px;border-top:1px solid rgba(255,255,255,.08);font-size:.78rem;color:rgba(255,255,255,.4);}
.sidebar-footer a{color:var(--accent);text-decoration:none;}

/* Main */
.main{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-width:0;}
.topbar{background:#fff;padding:14px 28px;border-bottom:1px solid #e8e8e8;display:flex;align-items:center;justify-content:space-between;}
.topbar h1{font-size:1rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;}
.topbar-user{font-size:.82rem;color:#888;}
.topbar-user strong{color:#111;}
.content{padding:24px 28px;}

/* Alert */
.alert{padding:11px 16px;border-radius:2px;margin-bottom:20px;font-size:.84rem;border-left:3px solid;}
.alert-success{background:#f0fdf4;border-color:var(--success);color:#1e8449;}
.alert-danger{background:#fef0ee;border-color:var(--danger);color:#c0392b;}

/* Toolbar */
.toolbar{display:flex;gap:12px;margin-bottom:18px;flex-wrap:wrap;align-items:center;}
.search-box{display:flex;gap:0;flex:1;min-width:220px;}
.search-box input{flex:1;border:1.5px solid #ddd;padding:9px 14px;font-size:.85rem;font-family:inherit;outline:none;}
.search-box input:focus{border-color:#111;}
.btn{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;font-size:.8rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;border:none;cursor:pointer;font-family:inherit;text-decoration:none;transition:all .2s;}
.btn-dark{background:var(--primary);color:#fff;} .btn-dark:hover{background:var(--accent);}
.btn-outline{background:#fff;border:1.5px solid #ddd;color:#555;} .btn-outline:hover{border-color:#111;color:#111;}
.btn-sm{padding:5px 12px;font-size:.75rem;}
.btn-danger{background:var(--danger);color:#fff;} .btn-danger:hover{background:#c0392b;}
.btn-warning{background:var(--warning);color:#fff;}
.btn-success{background:var(--success);color:#fff;}
select.filter-sel{border:1.5px solid #ddd;padding:9px 12px;font-size:.84rem;font-family:inherit;background:#fff;cursor:pointer;outline:none;}

/* Stats cards */
.stats-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;margin-bottom:22px;}
.stat-card{background:#fff;padding:18px 20px;border-top:3px solid var(--accent);}
.stat-card .label{font-size:.7rem;text-transform:uppercase;letter-spacing:1.5px;color:#999;margin-bottom:6px;}
.stat-card .value{font-size:1.6rem;font-weight:700;color:#111;}

/* Table */
.table-wrap{background:#fff;overflow-x:auto;}
table{width:100%;border-collapse:collapse;}
thead th{background:#111;color:#fff;padding:11px 14px;font-size:.72rem;text-transform:uppercase;letter-spacing:1.5px;text-align:left;white-space:nowrap;}
tbody tr{border-bottom:1px solid #f0f0f0;transition:background .15s;}
tbody tr:hover{background:#fafafa;}
td{padding:12px 14px;font-size:.84rem;vertical-align:middle;}
.badge{display:inline-block;padding:3px 10px;font-size:.68rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;border-radius:20px;}
.badge-admin{background:#111;color:#fff;}
.badge-user{background:#e8e8e8;color:#555;}
.avatar{width:34px;height:34px;border-radius:50%;background:var(--accent);display:inline-flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.85rem;flex-shrink:0;}
.user-info{display:flex;align-items:center;gap:10px;}
.user-name{font-weight:600;font-size:.88rem;}
.user-email{font-size:.76rem;color:#999;}

/* Pagination */
.pagination{display:flex;gap:6px;justify-content:flex-end;margin-top:16px;align-items:center;}
.pagination a,.pagination span{padding:6px 12px;font-size:.8rem;border:1.5px solid #ddd;color:#555;text-decoration:none;transition:all .2s;}
.pagination a:hover{border-color:#111;color:#111;}
.pagination .current{background:#111;color:#fff;border-color:#111;}
.pagination .disabled{opacity:.4;pointer-events:none;}

/* Modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:200;align-items:center;justify-content:center;}
.modal-overlay.open{display:flex;}
.modal{background:#fff;width:100%;max-width:420px;padding:28px 30px;}
.modal h3{font-size:1rem;text-transform:uppercase;letter-spacing:1.5px;margin-bottom:18px;border-bottom:1px solid #eee;padding-bottom:12px;}
.modal label{display:block;font-size:.73rem;text-transform:uppercase;letter-spacing:1.2px;color:#666;margin-bottom:6px;font-weight:600;}
.modal select{width:100%;border:1.5px solid #ddd;padding:10px 12px;font-size:.9rem;font-family:inherit;margin-bottom:18px;}
.modal-actions{display:flex;gap:10px;justify-content:flex-end;}

/* Modal thêm khách hàng */
.modal-add{max-width:560px;max-height:90vh;overflow-y:auto;}
.add-form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.add-form-group{margin-bottom:16px;}
.add-form-group label{display:block;font-size:.7rem;font-weight:600;text-transform:uppercase;letter-spacing:1px;color:#777;margin-bottom:6px;}
.add-form-group input,.add-form-group textarea{
  width:100%;padding:9px 12px;border:1.5px solid #ddd;font-family:'Be Vietnam Pro',sans-serif;
  font-size:.85rem;color:#333;outline:none;transition:border .2s;background:#fafafa;
}
.add-form-group input:focus,.add-form-group textarea:focus{border-color:var(--accent);background:#fff;}
.add-form-group textarea{resize:vertical;min-height:70px;}
.add-form-group small{font-size:.68rem;color:#bbb;margin-top:4px;display:block;}
.required{color:#e74c3c;}
</style>
</head>
<body>

<!-- ═══ SIDEBAR ═══ -->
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
    Xin chào, <strong><?= htmlspecialchars($_SESSION['admin_name']) ?></strong><br>
    <a href="../logout.php">Đăng xuất</a>
  </div>
</aside>

<!-- ═══ MAIN ═══ -->
<main class="main">
  <div class="topbar">
    <h1>Quản lý Khách hàng</h1>
    <div class="topbar-user">Admin: <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong></div>
  </div>

  <div class="content">

    <?php if ($msg): ?>
    <div class="alert alert-<?= $msg_type ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <?php
    // Stats tổng
    $stats = $pdo->query("SELECT
        COUNT(*) AS total,
        SUM(role='ADMIN') AS admins,
        SUM(role='USER') AS users
        FROM users")->fetch();
    $orderStats = $pdo->query("SELECT COUNT(*) AS total_orders FROM orders")->fetch();
    ?>

    <!-- Stats -->
    <div class="stats-row">
      <div class="stat-card"><div class="label">Tổng tài khoản</div><div class="value"><?= $stats['total'] ?></div></div>
      <div class="stat-card"><div class="label">Khách hàng</div><div class="value"><?= $stats['users'] ?></div></div>
      <div class="stat-card"><div class="label">Quản trị viên</div><div class="value"><?= $stats['admins'] ?></div></div>
      <div class="stat-card"><div class="label">Tổng đơn hàng</div><div class="value"><?= $orderStats['total_orders'] ?></div></div>
    </div>

    <!-- Toolbar tìm kiếm -->
    <form method="GET" action="">
      <div class="toolbar">
        <div class="search-box">
          <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Tìm theo tên, email, username...">
          <button type="submit" class="btn btn-dark">Tìm</button>
        </div>
        <select name="role" class="filter-sel" onchange="this.form.submit()">
          <option value="">Tất cả vai trò</option>
          <option value="USER"  <?= $role==='USER'  ? 'selected':'' ?>>Khách hàng</option>
          <option value="ADMIN" <?= $role==='ADMIN' ? 'selected':'' ?>>Admin</option>
        </select>
        <?php if ($search || $role): ?>
          <a href="customers.php" class="btn btn-outline">Xóa lọc</a>
        <?php endif; ?>
        <button type="button" class="btn btn-dark" onclick="openAddModal()" style="margin-left:auto;">+ Thêm khách hàng</button>
      </div>
    </form>

    <!-- Bảng danh sách -->
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Khách hàng</th>
            <th>Liên hệ</th>
            <th>Vai trò</th>
            <th>Đơn hàng</th>
            <th>Tổng chi tiêu</th>
            <th>Ngày tạo</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($users)): ?>
          <tr><td colspan="8" style="text-align:center;padding:30px;color:#aaa;">Không tìm thấy khách hàng nào.</td></tr>
          <?php else: foreach($users as $u): ?>
          <tr>
            <td style="color:#aaa;font-size:.78rem;">#<?= $u['id'] ?></td>
            <td>
              <div class="user-info">
                <div class="avatar"><?= mb_strtoupper(mb_substr($u['full_name'],0,1)) ?></div>
                <div>
                  <div class="user-name"><?= htmlspecialchars($u['full_name']) ?></div>
                  <div class="user-email">@<?= htmlspecialchars($u['username']) ?></div>
                </div>
              </div>
            </td>
            <td>
              <div style="font-size:.82rem;"><?= htmlspecialchars($u['email']) ?></div>
              <div style="font-size:.76rem;color:#999;"><?= htmlspecialchars($u['phone'] ?? '—') ?></div>
            </td>
            <td>
              <span class="badge badge-<?= strtolower($u['role']) ?>">
                <?= $u['role'] === 'ADMIN' ? 'Admin' : 'Khách hàng' ?>
              </span>
            </td>
            <td style="text-align:center;font-weight:600;"><?= $u['order_count'] ?></td>
            <td style="font-weight:600;"><?= number_format($u['total_spent'],0,',','.') ?>đ</td>
            <td style="font-size:.78rem;color:#999;"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
            <td>
              <div style="display:flex;gap:6px;flex-wrap:wrap;">
                <a href="customer_detail.php?id=<?= $u['id'] ?>" class="btn btn-outline btn-sm">Xem</a>
                <button class="btn btn-warning btn-sm"
                  onclick="openRoleModal(<?= $u['id'] ?>, '<?= $u['full_name'] ?>', '<?= $u['role'] ?>')">Vai trò</button>
                <?php if($u['id'] !== (int)$_SESSION['admin_id']): ?>
                <button class="btn btn-danger btn-sm"
                  onclick="confirmDelete(<?= $u['id'] ?>, '<?= htmlspecialchars(addslashes($u['full_name'])) ?>')">Xóa</button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="pagination">
      <span style="font-size:.8rem;color:#999;margin-right:8px;">Trang <?= $page ?>/<?= $totalPages ?></span>
      <?php
      $qBase = http_build_query(['search'=>$search,'role'=>$role]);
      for($p=1; $p<=$totalPages; $p++):
        $link = "customers.php?$qBase&page=$p";
      ?>
        <?php if($p===$page): ?>
          <span class="current"><?= $p ?></span>
        <?php else: ?>
          <a href="<?= $link ?>"><?= $p ?></a>
        <?php endif; ?>
      <?php endfor; ?>
    </div>
    <?php endif; ?>
  </div><!-- /content -->
</main>

<!-- ═══ Modal đổi vai trò ═══ -->
<div class="modal-overlay" id="roleModal">
  <div class="modal">
    <h3>Thay đổi vai trò</h3>
    <form method="POST" action="">
      <input type="hidden" name="action" value="change_role">
      <input type="hidden" name="user_id" id="modal_user_id">
      <label>Khách hàng: <strong id="modal_user_name"></strong></label><br><br>
      <label>Vai trò mới</label>
      <select name="new_role" id="modal_new_role">
        <option value="USER">Khách hàng (USER)</option>
        <option value="ADMIN">Quản trị viên (ADMIN)</option>
      </select>
      <div class="modal-actions">
        <button type="button" class="btn btn-outline" onclick="closeModal()">Hủy</button>
        <button type="submit" class="btn btn-dark">Lưu thay đổi</button>
      </div>
    </form>
  </div>
</div>

<!-- ═══ Modal thêm khách hàng ═══ -->
<div class="modal-overlay" id="addModal">
  <div class="modal modal-add">
    <h3>➕ Thêm khách hàng mới</h3>
    <form method="POST" action="customers.php" novalidate>
      <input type="hidden" name="action" value="add_customer">

      <div class="add-form-row">
        <div class="add-form-group">
          <label>Họ và tên <span class="required">*</span></label>
          <input type="text" name="add_full_name" id="add_full_name"
                 value="<?= htmlspecialchars($add_old['add_full_name'] ?? '') ?>"
                 placeholder="Nguyễn Văn A" required>
        </div>
        <div class="add-form-group">
          <label>Số điện thoại</label>
          <input type="tel" name="add_phone" id="add_phone"
                 value="<?= htmlspecialchars($add_old['add_phone'] ?? '') ?>"
                 placeholder="0912 345 678">
        </div>
      </div>

      <div class="add-form-group">
        <label>Email <span class="required">*</span></label>
        <input type="email" name="add_email" id="add_email"
               value="<?= htmlspecialchars($add_old['add_email'] ?? '') ?>"
               placeholder="example@gmail.com" required>
      </div>

      <div class="add-form-row">
        <div class="add-form-group">
          <label>Tên đăng nhập <span class="required">*</span></label>
          <input type="text" name="add_username" id="add_username"
                 value="<?= htmlspecialchars($add_old['add_username'] ?? '') ?>"
                 placeholder="nguyenvana" required>
        </div>
        <div class="add-form-group">
          <label>Mật khẩu <span class="required">*</span></label>
          <input type="password" name="add_password" id="add_password" placeholder="Tối thiểu 6 ký tự" required>
          <small>Sẽ được mã hóa tự động.</small>
        </div>
      </div>

      <div class="add-form-group">
        <label>Địa chỉ</label>
        <textarea name="add_address" id="add_address" placeholder="Địa chỉ giao hàng..."><?= htmlspecialchars($add_old['add_address'] ?? '') ?></textarea>
      </div>

      <div class="modal-actions">
        <button type="button" class="btn btn-outline" onclick="closeAddModal()">Hủy</button>
        <button type="submit" class="btn btn-dark">💾 Lưu khách hàng</button>
      </div>
    </form>
  </div>
</div>

<!-- ═══ Form xóa ẩn ═══ -->
<form method="POST" id="deleteForm" style="display:none;">
  <input type="hidden" name="action" value="delete">
  <input type="hidden" name="user_id" id="delete_uid">
</form>

<script>
function openRoleModal(id, name, currentRole) {
  document.getElementById('modal_user_id').value = id;
  document.getElementById('modal_user_name').textContent = name;
  document.getElementById('modal_new_role').value = currentRole;
  document.getElementById('roleModal').classList.add('open');
}
function closeModal() {
  document.getElementById('roleModal').classList.remove('open');
}
document.getElementById('roleModal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});
function confirmDelete(id, name) {
  if (!confirm('Bạn có chắc muốn XÓA tài khoản "' + name + '"?\nHành động này không thể hoàn tác!')) return;
  document.getElementById('delete_uid').value = id;
  document.getElementById('deleteForm').submit();
}
function openAddModal() {
  document.getElementById('addModal').classList.add('open');
}
function closeAddModal() {
  document.getElementById('addModal').classList.remove('open');
}
document.getElementById('addModal').addEventListener('click', function(e) {
  if (e.target === this) closeAddModal();
});
// Tự động mở lại modal nếu có lỗi khi submit
<?php if (!empty($reopen_add)): ?>
window.addEventListener('DOMContentLoaded', function(){ openAddModal(); });
<?php endif; ?>
</script>
</body>
</html>
