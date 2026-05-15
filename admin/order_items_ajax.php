<?php
/**
 * admin/order_items_ajax.php
 * Trả về HTML danh sách sản phẩm trong 1 đơn hàng (gọi bởi AJAX).
 */
require_once 'auth_check.php';
require_once '../connect.php';

$order_id = (int)($_GET['order_id'] ?? 0);
if (!$order_id) { echo '<em>ID không hợp lệ.</em>'; exit; }

$items = $pdo->prepare(
  "SELECT od.*, p.name AS product_name, p.image_url
   FROM order_details od
   LEFT JOIN products p ON p.id = od.product_id
   WHERE od.order_id = ?"
);
$items->execute([$order_id]);
$items = $items->fetchAll();

if (empty($items)) { echo '<em>Không có sản phẩm trong đơn hàng này.</em>'; exit; }

echo '<table style="width:100%;border-collapse:collapse;font-size:.81rem;">';
echo '<thead><tr style="background:#eee;">';
echo '<th style="padding:6px 10px;text-align:left;">Sản phẩm</th>';
echo '<th style="padding:6px 10px;">Size</th>';
echo '<th style="padding:6px 10px;">Màu</th>';
echo '<th style="padding:6px 10px;">SL</th>';
echo '<th style="padding:6px 10px;text-align:right;">Đơn giá</th>';
echo '<th style="padding:6px 10px;text-align:right;">Thành tiền</th>';
echo '</tr></thead><tbody>';

foreach ($items as $it) {
    $total = $it['quantity'] * $it['price'];
    echo '<tr style="border-bottom:1px solid #eee;">';
    echo '<td style="padding:7px 10px;font-weight:500;">' . htmlspecialchars($it['product_name'] ?? '#'.$it['product_id']) . '</td>';
    echo '<td style="padding:7px 10px;text-align:center;">' . htmlspecialchars($it['selected_size'] ?? '—') . '</td>';
    echo '<td style="padding:7px 10px;text-align:center;">' . htmlspecialchars($it['selected_color'] ?? '—') . '</td>';
    echo '<td style="padding:7px 10px;text-align:center;">' . $it['quantity'] . '</td>';
    echo '<td style="padding:7px 10px;text-align:right;">' . number_format($it['price'],0,',','.') . 'đ</td>';
    echo '<td style="padding:7px 10px;text-align:right;font-weight:600;">' . number_format($total,0,',','.') . 'đ</td>';
    echo '</tr>';
}
echo '</tbody></table>';
