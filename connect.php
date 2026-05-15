<?php
/**
 * connect.php
 * Kết nối database MySQL bằng PDO (PHP Data Objects)
 * Sử dụng PDO để chống SQL Injection qua Prepared Statements
 */

// -------------------------------------------------------
// Cấu hình kết nối database
// -------------------------------------------------------
define('DB_HOST', 'localhost');
define('DB_NAME', 'luonvuituoi_db');
define('DB_USER', 'root');
define('DB_PASS', '123456');  // Mật khẩu MySQL của máy này
define('DB_CHARSET', 'utf8mb4');

// -------------------------------------------------------
// Tạo kết nối PDO
// -------------------------------------------------------
try {
    // Data Source Name (DSN)
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

    // Các tùy chọn cho PDO
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Ném Exception khi có lỗi SQL
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Mặc định fetch dưới dạng mảng kết hợp
        PDO::ATTR_EMULATE_PREPARES   => false,                   // Dùng Prepared Statements thực sự (không giả lập)
    ];

    // Khởi tạo đối tượng PDO - biến $pdo sẽ được dùng ở tất cả các trang khác
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

} catch (PDOException $e) {
    // Lỗi kết nối: chỉ hiển thị thông tin lỗi khi đang phát triển.
    // Khi đưa lên production, hãy thay bằng: error_log($e->getMessage()); die('Lỗi hệ thống.');
    die('<div style="font-family:sans-serif;padding:20px;color:#c0392b;background:#fef0ee;border-left:4px solid #e74c3c;">
        <strong>Lỗi kết nối Database:</strong> ' . $e->getMessage() . '
    </div>');
}
