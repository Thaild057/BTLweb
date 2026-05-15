<?php
/**
 * login.php
 * Trang đăng nhập - chỉ cho phép tài khoản có role = 'ADMIN' truy cập dashboard.
 *
 * Luồng hoạt động:
 *  1. Nếu đã đăng nhập (session tồn tại) → chuyển thẳng vào dashboard.
 *  2. Khi form POST được gửi → validate → truy vấn DB → kiểm tra role.
 *  3. Đúng thông tin & role ADMIN → tạo session → redirect dashboard.
 *  4. Sai → hiển thị thông báo lỗi.
 */

// Khởi động Session (phải đứng đầu tiên, trước khi có bất kỳ output nào)
session_start();

// -------------------------------------------------------
// Nếu admin đã đăng nhập → chuyển thẳng vào dashboard
// -------------------------------------------------------
if (isset($_SESSION['admin_id'])) {
    header('Location: admin/dashboard.php');
    exit;
}

// -------------------------------------------------------
// Kết nối database
// -------------------------------------------------------
require_once 'connect.php'; // $pdo được khởi tạo từ đây

// -------------------------------------------------------
// Khởi tạo biến lỗi
// -------------------------------------------------------
$error_message = '';
$username_value = ''; // Giữ lại giá trị username khi submit lỗi

// -------------------------------------------------------
// Xử lý khi form được submit (phương thức POST)
// -------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Lấy dữ liệu từ form và làm sạch khoảng trắng thừa
    $username_input = trim($_POST['username'] ?? '');
    $password_input = trim($_POST['password'] ?? '');
    $username_value = htmlspecialchars($username_input); // Lưu lại để điền vào form

    // --- Bước 1: Validate đầu vào cơ bản ---
    if (empty($username_input) || empty($password_input)) {
        $error_message = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';

    } else {
        // --- Bước 2: Truy vấn database dùng Prepared Statement ---
        // KHÔNG BAO GIỜ nhúng $username_input trực tiếp vào chuỗi SQL!
        // Dùng placeholder :username để PDO tự escape → chống SQL Injection.
        $sql = "SELECT id, full_name, email, username, password, role
                FROM users
                WHERE username = :username
                LIMIT 1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':username' => $username_input]);
        $user = $stmt->fetch(); // Trả về mảng kết hợp hoặc false

        // --- Bước 3: Kiểm tra user tồn tại và mật khẩu ---
        // password_verify() so sánh mật khẩu nhập vào với hash trong DB (bcrypt).
        // Nếu DB đang lưu mật khẩu dạng plain text (không khuyến khích),
        // hãy tạm thời dùng: $password_input === $user['password']
        // Cho phép cả plain text (nếu DB chưa hash) lẫn bcrypt
        $passwordOk = password_verify($password_input, $user['password'])
                   || $password_input === $user['password'];

        if ($user && $passwordOk) {

            session_regenerate_id(true);

            // Lưu thông tin chung vào Session
            $_SESSION['user_id']       = $user['id'];
            $_SESSION['user_username'] = $user['username'];
            $_SESSION['user_name']     = $user['full_name'];
            $_SESSION['user_role']     = $user['role'];

            // Tương thích với admin pages cũ
            if ($user['role'] === 'ADMIN') {
                $_SESSION['admin_id']       = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                $_SESSION['admin_name']     = $user['full_name'];
                $_SESSION['admin_role']     = $user['role'];
                header('Location: admin/dashboard.php');
            } else {
                // User thường → về trang chủ
                header('Location: index.php');
            }
            exit;

        } else {
            $error_message = 'Tên đăng nhập hoặc mật khẩu không đúng. Vui lòng thử lại.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập Admin | Luôn Vui Tươi</title>
    <meta name="description" content="Trang đăng nhập quản trị viên - Luôn Vui Tươi">
    <!-- Không index trang admin -->
    <meta name="robots" content="noindex, nofollow">

    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Be Vietnam Pro', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f2f2f0;
            padding: 20px;
        }

        .login-page-wrapper {
            display: flex;
            width: 100%;
            max-width: 900px;
            min-height: 560px;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.13);
            overflow: hidden;
        }

        /* ===== Panel trái - Trang trí ===== */
        .login-panel-left {
            flex: 1;
            background: #111;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 50px 40px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .login-panel-left::before {
            content: '';
            position: absolute;
            top: -80px;
            left: -80px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(140, 144, 126, 0.18);
        }

        .login-panel-left::after {
            content: '';
            position: absolute;
            bottom: -60px;
            right: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
        }

        .left-logo {
            position: relative;
            z-index: 1;
            margin-bottom: 32px;
        }

        .left-tagline {
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-align: center;
            line-height: 1.4;
            position: relative;
            z-index: 1;
            margin-bottom: 16px;
        }

        .left-desc {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.55);
            text-align: center;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 1;
            line-height: 1.8;
        }

        .left-divider {
            width: 40px;
            height: 2px;
            background: #8C907E;
            margin: 20px auto;
            position: relative;
            z-index: 1;
        }

        .admin-badge {
            position: relative;
            z-index: 1;
            margin-top: 24px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 6px 18px;
            font-size: 0.7rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.5);
        }

        /* ===== Panel phải - Form ===== */
        .login-panel-right {
            flex: 1;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px 45px;
        }

        .form-header {
            margin-bottom: 28px;
        }

        .form-header h2 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #111;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 6px;
        }

        .form-header p {
            font-size: 0.85rem;
            color: #999;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 0.73rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #555;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            border: 1.5px solid #e0e0e0;
            padding: 13px 16px;
            font-size: 0.93rem;
            color: #333;
            transition: border-color 0.25s, box-shadow 0.25s;
            outline: none;
            font-family: inherit;
            background: #fafafa;
        }

        .form-control:focus {
            border-color: #111;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(17, 17, 17, 0.06);
        }

        .btn-login {
            width: 100%;
            background: #111;
            color: white;
            border: none;
            padding: 15px;
            text-transform: uppercase;
            letter-spacing: 2.5px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            font-family: inherit;
        }

        .btn-login:hover {
            background: #8C907E;
        }

        /* ===== Thông báo lỗi (render từ PHP) ===== */
        .alert-php-error {
            background: #fef0ee;
            border-left: 3px solid #e74c3c;
            color: #c0392b;
            padding: 11px 15px;
            margin-bottom: 20px;
            font-size: 0.84rem;
            animation: alertIn 0.3s ease;
        }

        @keyframes alertIn {
            from {
                opacity: 0;
                transform: translateY(-6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-footer {
            text-align: center;
            margin-top: 28px;
        }

        .form-footer a {
            font-size: 0.82rem;
            color: #8f8f8f;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: color 0.2s;
        }

        .form-footer a:hover {
            color: #111;
        }

        .form-footer a span {
            color: #111;
            font-weight: 600;
        }

        @media (max-width: 640px) {
            .login-panel-left {
                display: none;
            }

            .login-panel-right {
                padding: 40px 28px;
            }
        }
    </style>
</head>

<body>

    <div class="login-page-wrapper">

        <!-- ===== Panel trái - Trang trí ===== -->
        <div class="login-panel-left">
            <div class="left-logo">
                <a href="index.html">
                    <svg width="112" height="45" viewBox="0 0 112 45" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M30 10 H36 V30 H50 V36 H30 V10 Z" fill="white" />
                        <path d="M52 10 H59 L68 31 L77 10 H84 L71 36 H65 L52 10 Z" fill="white" />
                    </svg>
                </a>
            </div>
            <div class="left-tagline">Quản Trị<br>Hệ Thống</div>
            <div class="left-divider"></div>
            <p class="left-desc">Trang quản trị dành riêng<br>cho Admin của hệ thống<br>Luôn Vui Tươi.</p>
            <div class="admin-badge">Admin Portal</div>
        </div>

        <!-- ===== Panel phải - Form đăng nhập ===== -->
        <div class="login-panel-right">

            <div class="form-header">
                <h2>Đăng Nhập</h2>
                <p>Nhập thông tin quản trị viên của bạn để tiếp tục.</p>
            </div>

            <?php
            // Hiển thị thông báo lỗi từ PHP nếu có
            // htmlspecialchars() đã được xử lý trên $error_message ở trên
            if (!empty($error_message)) : ?>
                <div class="alert-php-error" role="alert">
                    ✗ <?= $error_message ?>
                </div>
            <?php endif; ?>

            <!--
                Action = "" → submit về chính trang này (login.php).
                method="post" → dữ liệu không hiển thị trên URL.
            -->
            <form action="" method="post" novalidate id="loginForm">

                <div class="form-group">
                    <label for="username" class="form-label">Tên đăng nhập</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="form-control"
                        placeholder="Nhập username..."
                        autocomplete="username"
                        required
                        value="<?= $username_value /* Giữ lại giá trị nếu submit lỗi */ ?>">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Nhập mật khẩu..."
                        autocomplete="current-password"
                        required>
                </div>

                <button type="submit" class="btn-login">Đăng Nhập</button>
            </form>

            <div class="form-footer">
                <a href="index.html">← <span>Quay lại trang chủ</span></a>
            </div>

        </div><!-- end .login-panel-right -->

    </div><!-- end .login-page-wrapper -->

</body>

</html>
