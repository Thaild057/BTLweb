<?php
/**
 * setup_admin.php
 * Chạy file này MỘT LẦN để tạo tài khoản admin mẫu trong database.
 * Truy cập: http://localhost/shopbanquanao/BTLweb/setup_admin.php
 * XÓA FILE NÀY sau khi chạy xong!
 */
require_once 'connect.php';

// Thông tin tài khoản admin mẫu
$admin_data = [
    'full_name' => 'Quản Trị Viên',
    'email'     => 'admin@luonvuituoi.vn',
    'username'  => 'admin',
    'password'  => password_hash('admin123', PASSWORD_DEFAULT), // bcrypt hash
    'phone'     => '0901234567',
    'address'   => '123 Đường Thời Trang, TP. HCM',
    'role'      => 'ADMIN',
];

// Kiểm tra xem admin đã tồn tại chưa
$check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$check->execute([$admin_data['username']]);

if ($check->fetch()) {
    echo '<div style="font-family:sans-serif;padding:30px;background:#fff3cd;border-left:4px solid #f39c12;">
        ⚠️ Tài khoản <strong>admin</strong> đã tồn tại trong database.<br>
        Không cần chạy lại. Hãy <a href="login.php">đăng nhập</a>.
    </div>';
} else {
    $sql = "INSERT INTO users (full_name, email, username, password, phone, address, role)
            VALUES (:full_name, :email, :username, :password, :phone, :address, :role)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($admin_data);

    $id = $pdo->lastInsertId();

    echo '<div style="font-family:sans-serif;padding:30px;background:#f0fdf4;border-left:4px solid #27ae60;">
        ✅ <strong>Tạo tài khoản admin thành công!</strong><br><br>
        ID: <strong>' . $id . '</strong><br>
        Username: <strong>admin</strong><br>
        Password: <strong>admin123</strong><br>
        Role: <strong>ADMIN</strong><br><br>
        <a href="login.php" style="background:#111;color:#fff;padding:10px 20px;text-decoration:none;font-weight:600;">
            → Đăng nhập ngay
        </a><br><br>
        <span style="color:#e74c3c;font-size:.85rem;">⚠️ Hãy XÓA file <strong>setup_admin.php</strong> sau khi đăng nhập!</span>
    </div>';
}
?>
