<?php
require_once 'auth_check.php';
require_once '../connect.php';

// ── Thống kê tổng quan ─────────────────────────────────
$stats = $pdo->query("
    SELECT
        (SELECT COUNT(*) FROM users)                               AS total_users,
        (SELECT COUNT(*) FROM users WHERE role='USER')            AS total_customers,
        (SELECT COUNT(*) FROM products)                           AS total_products,
        (SELECT COUNT(*) FROM orders)                             AS total_orders,
        (SELECT COUNT(*) FROM orders WHERE status='PENDING')      AS pending_orders,
        (SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status='DELIVERED') AS revenue
")->fetch();

// ── Đơn hàng mới nhất ─────────────────────────────────
$recent_orders = $pdo->query("
    SELECT o.id, o.total_amount, o.status, o.order_date,
           u.full_name, u.email
    FROM orders o
    LEFT JOIN users u ON u.id = o.user_id
    ORDER BY o.order_date DESC
    LIMIT 8
")->fetchAll();

// ── Khách hàng mới đăng ký ────────────────────────────
$new_users = $pdo->query("
    SELECT id, full_name, email, role, created_at
    FROM users ORDER BY created_at DESC LIMIT 6
")->fetchAll();

$statusColor = ['PENDING'=>'#f39c12','PROCESSING'=>'#3498db','SHIPPED'=>'#9b59b6','DELIVERED'=>'#27ae60','CANCELLED'=>'#e74c3c'];
$statusLabel = ['PENDING'=>'Chờ xử lý','PROCESSING'=>'Đang xử lý','SHIPPED'=>'Đang giao','DELIVERED'=>'Đã giao','CANCELLED'=>'Đã hủy'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard | Admin LVT</title>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--primary:#111;--accent:#8C907E;--sidebar-w:240px;}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Be Vietnam Pro',sans-serif;background:#f4f4f2;display:flex;min-height:100vh;color:#333;}
.sidebar{width:var(--sidebar-w);background:var(--primary);color:#fff;display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:100;overflow-y:auto;}
.sidebar-brand{padding:24px 20px;border-bottom:1px solid rgba(255,255,255,.08);font-size:.9rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;}
.sidebar-brand span{color:var(--accent);}
.sidebar-nav{padding:16px 0;flex:1;}
.nav-label{font-size:.65rem;letter-spacing:2px;color:rgba(255,255,255,.3);padding:12px 20px 6px;text-transform:uppercase;}
.nav-item a{display:flex;align-items:center;gap:10px;padding:10px 20px;color:rgba(255,255,255,.6);text-decoration:none;font-size:.85rem;transition:all .2s;}
.nav-item a:hover,.nav-item a.active{background:rgba(255,255,255,.08);color:#fff;border-left:3px solid var(--accent);}
.sidebar-footer{padding:16px 20px;border-top:1px solid rgba(255,255,255,.08);font-size:.78rem;color:rgba(255,255,255,.4);}
.sidebar-footer a{color:var(--accent);text-decoration:none;}
.main{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-width:0;}
.topbar{background:#fff;padding:14px 28px;border-bottom:1px solid #e8e8e8;display:flex;align-items:center;justify-content:space-between;}
.topbar h1{font-size:1rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;}
.topbar-right{font-size:.82rem;color:#888;}
.topbar-right strong{color:#111;}
.content{padding:24px 28px;}
.section-title{font-size:.72rem;text-transform:uppercase;letter-spacing:2px;color:#999;font-weight:600;margin-bottom:14px;}

/* Stat cards */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px;margin-bottom:26px;}
.stat-card{background:#fff;padding:20px;border-top:3px solid var(--accent);position:relative;overflow:hidden;}
.stat-card .icon{position:absolute;right:16px;top:16px;font-size:1.6rem;opacity:.12;}
.stat-card .label{font-size:.68rem;text-transform:uppercase;letter-spacing:1.5px;color:#999;margin-bottom:8px;}
.stat-card .value{font-size:1.8rem;font-weight:700;color:#111;line-height:1;}
.stat-card .sub{font-size:.75rem;color:#aaa;margin-top:6px;}
.stat-card.highlight{border-color:#111;background:#111;color:#fff;}
.stat-card.highlight .label{color:rgba(255,255,255,.5);}
.stat-card.highlight .value{color:#fff;}
.stat-card.highlight .sub{color:rgba(255,255,255,.4);}

/* Two-col layout */
.grid2{display:grid;grid-template-columns:1.3fr 1fr;gap:18px;}
.card{background:#fff;padding:22px;}
.card-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;padding-bottom:10px;border-bottom:1px solid #f0f0f0;}
.card-head h3{font-size:.78rem;text-transform:uppercase;letter-spacing:2px;color:#666;font-weight:600;}
.card-head a{font-size:.75rem;color:var(--accent);text-decoration:none;letter-spacing:.5px;}
.card-head a:hover{color:#111;}

/* Table */
table{width:100%;border-collapse:collapse;}
thead th{font-size:.68rem;text-transform:uppercase;letter-spacing:1.3px;color:#aaa;padding:7px 10px;text-align:left;border-bottom:1px solid #f0f0f0;}
tbody td{padding:10px 10px;font-size:.82rem;border-bottom:1px solid #f8f8f8;vertical-align:middle;}
tbody tr:hover{background:#fafafa;}
tbody tr:last-child td{border:none;}
.status-pill{display:inline-block;padding:2px 9px;border-radius:20px;font-size:.66rem;font-weight:700;letter-spacing:.8px;color:#fff;}
.badge{display:inline-block;padding:2px 8px;border-radius:20px;font-size:.66rem;font-weight:700;letter-spacing:.8px;}
.badge-admin{background:#111;color:#fff;} .badge-user{background:#e8e8e8;color:#555;}

/* New users list */
.user-row{display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid #f8f8f8;}
.user-row:last-child{border:none;}
.avatar{width:32px;height:32px;border-radius:50%;background:var(--accent);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.82rem;flex-shrink:0;}
.user-name{font-size:.83rem;font-weight:600;}
.user-email{font-size:.73rem;color:#aaa;}
.user-date{font-size:.72rem;color:#bbb;margin-left:auto;white-space:nowrap;}

@media(max-width:860px){.grid2{grid-template-columns:1fr;}}
</style>
</head>
<body>

<aside class="sidebar">
  <div class="sidebar-brand">LVT <span>Admin</span></div>
  <nav class="sidebar-nav">
    <div class="nav-label">Tổng quan</div>
    <div class="nav-item"><a href="dashboard.php" class="active">&#9632; Dashboard</a></div>
    <div class="nav-label">Quản lý</div>
    <div class="nav-item"><a href="customers.php">&#9632; Khách hàng</a></div>
    <div class="nav-item"><a href="#">&#9632; Sản phẩm</a></div>
    <div class="nav-item"><a href="#">&#9632; Đơn hàng</a></div>
    <div class="nav-label">Website</div>
    <div class="nav-item"><a href="../index.html" target="_blank">&#9632; Xem trang chủ</a></div>
  </nav>
  <div class="sidebar-footer">
    Xin chào, <strong><?= htmlspecialchars($_SESSION['admin_name']) ?></strong><br>
    <a href="../logout.php">Đăng xuất &rarr;</a>
  </div>
</aside>

<main class="main">
  <div class="topbar">
    <h1>Dashboard</h1>
    <div class="topbar-right">
      <?= date('l, d/m/Y') ?> &nbsp;|&nbsp;
      <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong>
    </div>
  </div>

  <div class="content">

    <!-- Stat cards -->
    <div class="stats-grid">
      <div class="stat-card highlight">
        <div class="icon">💰</div>
        <div class="label">Doanh thu</div>
        <div class="value"><?= number_format($stats['revenue']/1000000,1,',','.') ?>M</div>
        <div class="sub">Từ đơn đã giao</div>
      </div>
      <div class="stat-card">
        <div class="icon">📦</div>
        <div class="label">Tổng đơn hàng</div>
        <div class="value"><?= $stats['total_orders'] ?></div>
        <div class="sub"><?= $stats['pending_orders'] ?> đơn chờ xử lý</div>
      </div>
      <div class="stat-card">
        <div class="icon">👥</div>
        <div class="label">Khách hàng</div>
        <div class="value"><?= $stats['total_customers'] ?></div>
        <div class="sub"><?= $stats['total_users'] ?> tài khoản tổng</div>
      </div>
      <div class="stat-card">
        <div class="icon">👕</div>
        <div class="label">Sản phẩm</div>
        <div class="value"><?= $stats['total_products'] ?></div>
        <div class="sub">Đang kinh doanh</div>
      </div>
    </div>

    <div class="grid2">

      <!-- Đơn hàng gần đây -->
      <div class="card">
        <div class="card-head">
          <h3>Đơn hàng gần đây</h3>
          <a href="#">Xem tất cả &rarr;</a>
        </div>
        <table>
          <thead>
            <tr>
              <th>#</th><th>Khách hàng</th><th>Trạng thái</th><th>Tổng tiền</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach($recent_orders as $o):
            $sc = $statusColor[$o['status']] ?? '#999';
            $sl = $statusLabel[$o['status']] ?? $o['status'];
          ?>
            <tr>
              <td style="color:#bbb;font-size:.76rem;">#<?= $o['id'] ?></td>
              <td>
                <div style="font-weight:500;font-size:.83rem;"><?= htmlspecialchars($o['full_name'] ?? 'Khách vãng lai') ?></div>
                <div style="font-size:.72rem;color:#aaa;"><?= date('d/m H:i', strtotime($o['order_date'])) ?></div>
              </td>
              <td>
                <span class="status-pill" style="background:<?= $sc ?>"><?= $sl ?></span>
              </td>
              <td style="font-weight:600;"><?= number_format($o['total_amount'],0,',','.') ?>đ</td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Khách hàng mới -->
      <div class="card">
        <div class="card-head">
          <h3>Tài khoản mới</h3>
          <a href="customers.php">Quản lý &rarr;</a>
        </div>
        <?php foreach($new_users as $u): ?>
        <div class="user-row">
          <div class="avatar"><?= mb_strtoupper(mb_substr($u['full_name'],0,1)) ?></div>
          <div>
            <div class="user-name"><?= htmlspecialchars($u['full_name']) ?>
              <span class="badge badge-<?= strtolower($u['role']) ?>" style="margin-left:5px;">
                <?= $u['role']==='ADMIN' ? 'Admin' : 'User' ?>
              </span>
            </div>
            <div class="user-email"><?= htmlspecialchars($u['email']) ?></div>
          </div>
          <div class="user-date"><?= date('d/m/Y', strtotime($u['created_at'])) ?></div>
        </div>
        <?php endforeach; ?>
      </div>

    </div><!-- /grid2 -->
  </div><!-- /content -->
</main>

</body>
</html>
