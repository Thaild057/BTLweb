<?php
/**
 * admin/auth_check.php
 * Middleware bảo vệ tất cả trang admin.
 * Include file này ở đầu mỗi trang admin.
 * Nếu chưa đăng nhập hoặc không phải ADMIN → redirect về login.
 */
session_start();

if (!isset($_SESSION['admin_id']) || $_SESSION['admin_role'] !== 'ADMIN') {
    // Lưu lại URL hiện tại để redirect về sau khi login (tuỳ chọn)
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: ../login.php?error=unauthorized');
    exit;
}
