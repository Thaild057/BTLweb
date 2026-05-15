<?php
/**
 * logout.php
 * Hủy session và chuyển về trang đăng nhập.
 */
session_start();
session_unset();
session_destroy();
header('Location: login.php?logout=1');
exit;
