<?php
session_start();
require_once 'connect.php';

$id = (int)($_GET['id'] ?? 0);
$product = null;
if ($id > 0) {
    $st = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $st->execute([$id]);
    $product = $st->fetch();
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <title id="page-title">Chi Tiết Sản Phẩm - Luôn Vui Tươi</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" id="page-desc" content="Chi tiết sản phẩm thời trang cao cấp - Luôn Vui Tươi">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="css/vendor.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
  <link rel="stylesheet" type="text/css" href="style.css">
  <link rel="stylesheet" type="text/css" href="css/product.css">
  <!-- MỚI -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
</head>

<body class="product-page">
<svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
  <defs>
    <symbol xmlns="http://www.w3.org/2000/svg" id="instagram" viewBox="0 0 15 15"><path fill="none" stroke="currentColor" d="M11 3.5h1M4.5.5h6a4 4 0 0 1 4 4v6a4 4 0 0 1-4 4h-6a4 4 0 0 1-4-4v-6a4 4 0 0 1 4-4Zm3 10a3 3 0 1 1 0-6a3 3 0 0 1 0 6Z" /></symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="facebook" viewBox="0 0 15 15"><path fill="none" stroke="currentColor" d="M7.5 14.5a7 7 0 1 1 0-14a7 7 0 0 1 0 14Zm0 0v-8a2 2 0 0 1 2-2h.5m-5 4h5" /></symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="twitter" viewBox="0 0 15 15"><path fill="currentColor" d="m14.478 1.5l.5-.033a.5.5 0 0 0-.871-.301l.371.334Zm-.498 2.959a.5.5 0 1 0-1 0h1Zm-6.49.082h-.5h.5Zm0 .959h.5h-.5Zm-6.99 7V12a.5.5 0 0 0-.278.916L.5 12.5Zm.998-11l.469-.175a.5.5 0 0 0-.916-.048l.447.223Zm3.994 9l.354.353a.5.5 0 0 0-.195-.827l-.159.474Z" /></symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="heart" viewBox="0 0 24 24"><path fill="currentColor" d="M20.16 4.61A6.27 6.27 0 0 0 12 4a6.27 6.27 0 0 0-8.16 9.48l7.45 7.45a1 1 0 0 0 1.42 0l7.45-7.45a6.27 6.27 0 0 0 0-8.87Zm-1.41 7.46L12 18.81l-6.75-6.74a4.28 4.28 0 0 1 3-7.3a4.25 4.25 0 0 1 3 1.25a1 1 0 0 0 1.42 0a4.27 4.27 0 0 1 6 6.05Z" /></symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="cart" viewBox="0 0 24 24"><path fill="currentColor" d="M8.5 19a1.5 1.5 0 1 0 1.5 1.5A1.5 1.5 0 0 0 8.5 19ZM19 16H7a1 1 0 0 1 0-2h8.491a3.013 3.013 0 0 0 2.885-2.176l1.585-5.55A1 1 0 0 0 19 5H6.74a3.007 3.007 0 0 0-2.82-2H3a1 1 0 0 0 0 2h.921a1.005 1.005 0 0 1 .962.725l.155.545v.005l1.641 5.742A3 3 0 0 0 7 18h12a1 1 0 0 0 0-2Zm-1.326-9l-1.22 4.274a1.005 1.005 0 0 1-.963.726H8.754l-.255-.892L7.326 7ZM16.5 19a1.5 1.5 0 1 0 1.5 1.5a1.5 1.5 0 0 0-1.5-1.5Z" /></symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="search" viewBox="0 0 24 24"><path fill="currentColor" d="M21.71 20.29L18 16.61A9 9 0 1 0 16.61 18l3.68 3.68a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.39ZM11 18a7 7 0 1 1 7-7a7 7 0 0 1-7 7Z" /></symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="arrow-left" viewBox="0 0 24 24"><path fill="currentColor" d="M17 11H9.41l3.3-3.29a1 1 0 1 0-1.42-1.42l-5 5a1 1 0 0 0-.21.33a1 1 0 0 0 0 .76a1 1 0 0 0 .21.33l5 5a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.42L9.41 13H17a1 1 0 0 0 0-2Z" /></symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="arrow-right" viewBox="0 0 24 24"><path fill="currentColor" d="M17.92 11.62a1 1 0 0 0-.21-.33l-5-5a1 1 0 0 0-1.42 1.42l3.3 3.29H7a1 1 0 0 0 0 2h7.59l-3.3 3.29a1 1 0 0 0 0 1.42a1 1 0 0 0 1.42 0l5-5a1 1 0 0 0 .21-.33a1 1 0 0 0 0-.76Z" /></symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="star-solid" viewBox="0 0 15 15"><path fill="currentColor" d="M7.953 3.788a.5.5 0 0 0-.906 0L6.08 5.85l-2.154.33a.5.5 0 0 0-.283.843l1.574 1.613l-.373 2.284a.5.5 0 0 0 .736.518l1.92-1.063l1.921 1.063a.5.5 0 0 0 .736-.519l-.373-2.283l1.574-1.613a.5.5 0 0 0-.283-.844L8.921 5.85l-.968-2.062Z" /></symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="star-outline" viewBox="0 0 15 15"><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M7.5 9.804L5.337 11l.413-2.533L4 6.674l2.418-.37L7.5 4l1.082 2.304l2.418.37l-1.75 1.793L9.663 11L7.5 9.804Z" /></symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="youtube" viewBox="0 0 15 15"><path fill="currentColor" d="m1.61 12.738l-.104.489l.105-.489Zm11.78 0l.104.489l-.105-.489Zm0-10.476l.104-.489l-.105.489Zm-11.78 0l.106.489l-.105-.489ZM6.5 5.5l.277-.416A.5.5 0 0 0 6 5.5h.5Zm0 4H6a.5.5 0 0 0 .777.416L6.5 9.5Zm3-2l.277.416a.5.5 0 0 0 0-.832L9.5 7.5Z" /></symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="pinterest" viewBox="0 0 15 15"><path fill="none" stroke="currentColor" d="m4.5 13.5l3-7m-3.236 3a2.989 2.989 0 0 1-.764-2V7A3.5 3.5 0 0 1 7 3.5h1A3.5 3.5 0 0 1 11.5 7v.5a3 3 0 0 1-3 3a2.081 2.081 0 0 1-1.974-1.423L6.5 9m1 5.5a7 7 0 1 1 0-14a7 7 0 0 1 0 14Z" /></symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="trash" viewBox="0 0 24 24"><path fill="currentColor" d="M10 18a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1ZM20 6h-4V5a3 3 0 0 0-3-3h-2a3 3 0 0 0-3 3v1H4a1 1 0 0 0 0 2h1v11a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8h1a1 1 0 0 0 0-2ZM10 5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v1h-4Zm7 14a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1V8h10Zm-3-1a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1Z" /></symbol>
    <symbol xmlns="http://www.w3.org/2000/svg" id="user" viewBox="0 0 24 24"><path fill="currentColor" d="M15.71 12.71a6 6 0 1 0-7.42 0a10 10 0 0 0-6.22 8.18a1 1 0 0 0 2 .22a8 8 0 0 1 15.9 0a1 1 0 0 0 1 .89h.11a1 1 0 0 0 .88-1.1a10 10 0 0 0-6.25-8.19ZM12 12a4 4 0 1 1 4-4a4 4 0 0 1-4 4Z" /></symbol>
  </defs>
</svg>

<div class="preloader text-white fs-6 text-uppercase overflow-hidden"></div>

<div class="search-popup">
  <div class="search-popup-container">
    <form role="search" method="get" class="form-group" action="">
      <input type="search" id="search-form" class="form-control border-0 border-bottom" placeholder="Nhập và nhấn enter" value="" name="s" />
      <button type="submit" class="search-submit border-0 position-absolute bg-white" style="top: 15px;right: 15px;"><svg class="search" width="24" height="24"><use xlink:href="#search"></use></svg></button>
    </form>
  </div>
</div>

<div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasCart" aria-labelledby="My Cart">
  <div class="offcanvas-header justify-content-center">
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <div class="text-center py-5 text-secondary">Đang tải...</div>
  </div>
</div>

<nav class="navbar navbar-expand-lg bg-light text-uppercase fs-6 p-3 border-bottom align-items-center">
  <div class="container-fluid">
    <div class="row justify-content-between align-items-center w-100">
      <div class="col-auto">
        <a class="navbar-brand text-white" href="index.php">
          <svg width="112" height="45" viewBox="0 0 112 45" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M30 10 H36 V30 H50 V36 H30 V10 Z" fill="#111111"/>
            <path d="M52 10 H59 L68 31 L77 10 H84 L71 36 H65 L52 10 Z" fill="#111111"/>
          </svg>
        </a>
      </div>
      <div class="col-auto">
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
          <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
          </div>
          <div class="offcanvas-body">
            <ul class="navbar-nav justify-content-end flex-grow-1 gap-1 gap-md-5 pe-3">
              <li class="nav-item"><a class="nav-link" href="index.php">Trang Chủ</a></li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle active" href="shop.php" id="dropdownShop" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Cửa Hàng</a>
                <ul class="dropdown-menu list-unstyled" aria-labelledby="dropdownShop">
                  <li><a href="shop.php" class="dropdown-item item-anchor">Tất Cả Sản Phẩm</a></li>
                  <li><a href="shop.html?category=men" class="dropdown-item item-anchor">Đồ Nam</a></li>
                  <li><a href="shop.html?category=women" class="dropdown-item item-anchor">Đồ Nữ</a></li>
                  <li><a href="shop.html?category=accessories" class="dropdown-item item-anchor">Phụ Kiện</a></li>
                </ul>
              </li>
              <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
              <li class="nav-item"><a class="nav-link" href="about.php">Về Chúng Tôi</a></li>
              <li class="nav-item"><a class="nav-link" href="contact.php">Liên Hệ</a></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-3 col-lg-auto">
        <ul class="list-unstyled d-flex m-0 align-items-center">
          <li class="d-none d-lg-block">
            <a href="wishlist.php" class="text-uppercase mx-3">Yêu thích <span class="wishlist-count">(0)</span></a>
          </li>
          <li class="d-none d-lg-block">
            <a href="#" class="text-uppercase mx-3" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart" aria-controls="offcanvasCart">Giỏ hàng <span class="cart-count">(0)</span></a>
          </li>
          <li class="d-none d-lg-block">
            <a href="login.php" class="text-uppercase mx-3" id="navbar-login-btn">Đăng nhập</a>
          </li>
          <li class="d-lg-none">
            <a href="#" class="mx-2"><svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#heart"></use></svg></a>
          </li>
          <li class="d-lg-none">
            <a href="#" class="mx-2" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart" aria-controls="offcanvasCart"><svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#cart"></use></svg></a>
          </li>
          <li class="d-lg-none">
            <a href="login.php" class="mx-2"><svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#user"></use></svg></a>
          </li>
          <li class="search-box mx-2"><a href="#search" class="search-button"><svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#search"></use></svg></a></li>
        </ul>
      </div>
    </div>
  </div>
</nav>

<!-- Breadcrumb -->
<section class="page-hero">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-2">
        <li class="breadcrumb-item"><a href="index.php">Trang Chủ</a></li>
        <li class="breadcrumb-item"><a href="shop.php">Cửa Hàng</a></li>
        <li class="breadcrumb-item active" id="breadcrumb-product">
          <?= $product ? htmlspecialchars($product['name']) : 'Sản Phẩm' ?>
        </li>
      </ol>
    </nav>
  </div>
</section>

<!-- Product Detail -->
<section class="single-product py-5" id="product-detail-section">
  <div class="container">
    <?php if (!$product): ?>
    <div class="col-12 text-center py-5">
      <h3>Không tìm thấy sản phẩm</h3>
      <a href="shop.php" class="btn btn-dark mt-3">Quay lại cửa hàng</a>
    </div>
    <?php else: ?>
    <div class="row g-5" id="product-detail-content" data-product-id="<?= $product['id'] ?>">
      <!-- Gallery -->
      <div class="col-lg-6">
        <div class="product-main-image">
          <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid w-100">
        </div>
      </div>
      <!-- Thông tin sản phẩm -->
      <div class="col-lg-6">
        <?php if ($product['old_price']): ?>
        <span class="product-badge badge-sale-detail">Sale</span>
        <?php endif; ?>
        <h1 class="element-title text-uppercase" style="font-size:1.8rem;margin:.5rem 0;"><?= htmlspecialchars($product['name']) ?></h1>
        <div class="star-rating mb-2">
          <?php for($s=0;$s<5;$s++): ?><svg width="16" height="16" viewBox="0 0 15 15"><use xlink:href="#star-solid"></use></svg><?php endfor; ?>
        </div>
        <div class="product-price mb-4">
          <?php if ($product['old_price']): ?>
          <span class="old-price me-2" style="font-size:1.1rem;"><?= number_format($product['old_price'],0,',','.') ?>đ</span>
          <?php endif; ?>
          <span class="fw-bold" style="font-size:1.5rem;"><?= number_format($product['price'],0,',','.') ?>đ</span>
        </div>
        <p class="mb-4"><?= nl2br(htmlspecialchars($product['description'] ?? '')) ?></p>
        <div class="product-divider"></div>
        <!-- Kích cỡ -->
        <div class="mb-4 mt-3">
          <div class="size-label">Kích Cỡ:</div>
          <div class="size-options mt-2" id="size-options">
            <?php foreach(['S','M','L','XL','XXL'] as $i=>$sz): ?>
            <button class="size-btn <?= $i===1?'active':'' ?>"><?= $sz ?></button>
            <?php endforeach; ?>
          </div>
        </div>
        <!-- Số lượng + Thêm giỏ hàng -->
        <div class="d-flex gap-3 mb-4 flex-wrap">
          <div class="qty-wrapper product-qty">
            <button class="qty-btn quantity-left-minus">−</button>
            <input type="number" id="quantity" class="qty-input" value="1" min="1">
            <button class="qty-btn quantity-right-plus">+</button>
          </div>
          <button class="btn-add-to-cart flex-grow-1" id="btn-add-to-cart">Thêm Vào Giỏ Hàng</button>
        </div>
        <div class="product-divider"></div>
        <table class="table table-borderless table-sm mt-3" style="font-size:.85rem;">
          <tr><td style="color:#aaa;width:120px;">DANH MỤC</td><td><?= htmlspecialchars($product['category_name'] ?? '---') ?></td></tr>
          <tr><td style="color:#aaa;">TỒN KHO</td><td><?= (int)$product['stock_quantity'] ?> sản phẩm</td></tr>
        </table>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- Related Products -->
<section class="related-products best-sellers product-carousel py-5 position-relative overflow-hidden bg-light" id="related-products">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 mb-3">
      <h4 class="text-uppercase">Sản Phẩm Liên Quan</h4>
      <a href="shop.php" class="btn-link">Xem Tất Cả</a>
    </div>
    <div class="swiper product-swiper open-up">
      <div class="swiper-wrapper d-flex" id="related-products-swiper">
        <!-- Sẽ được render bởi JS -->
      </div>
      <div class="swiper-pagination"></div>
    </div>
    <div class="icon-arrow icon-arrow-left"><svg width="50" height="50" viewBox="0 0 24 24"><use xlink:href="#arrow-left"></use></svg></div>
    <div class="icon-arrow icon-arrow-right"><svg width="50" height="50" viewBox="0 0 24 24"><use xlink:href="#arrow-right"></use></svg></div>
  </div>
</section>

<!-- Footer -->
<footer id="footer" class="mt-5">
  <div class="container">
    <div class="row d-flex flex-wrap justify-content-between py-5">
      <div class="col-md-3 col-sm-6">
        <div class="footer-menu footer-menu-001">
          <div class="footer-intro mb-4">
            <svg width="112" height="45" viewBox="0 0 112 45" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M30 10 H36 V30 H50 V36 H30 V10 Z" fill="#111111"/>
              <path d="M52 10 H59 L68 31 L77 10 H84 L71 36 H65 L52 10 Z" fill="#111111"/>
            </svg>
          </div>
          <p>Sứ mệnh của chúng tôi là mang đến cho bạn những trải nghiệm mua sắm tuyệt vời nhất.</p>
          <div class="social-links">
            <ul class="list-unstyled d-flex flex-wrap gap-3">
              <li><a href="#" class="text-secondary"><svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#facebook"></use></svg></a></li>
              <li><a href="#" class="text-secondary"><svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#twitter"></use></svg></a></li>
              <li><a href="#" class="text-secondary"><svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#youtube"></use></svg></a></li>
              <li><a href="#" class="text-secondary"><svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#pinterest"></use></svg></a></li>
              <li><a href="#" class="text-secondary"><svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#instagram"></use></svg></a></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="footer-menu">
          <h5 class="widget-title text-uppercase mb-4">Liên Kết Nhanh</h5>
          <ul class="menu-list list-unstyled text-uppercase border-animation-left fs-6">
            <li class="menu-item"><a href="index.php" class="item-anchor">Trang Chủ</a></li>
            <li class="menu-item"><a href="shop.php" class="item-anchor">Cửa Hàng</a></li>
            <li class="menu-item"><a href="blog.php" class="item-anchor">Blog</a></li>
            <li class="menu-item"><a href="about.php" class="item-anchor">Về Chúng Tôi</a></li>
            <li class="menu-item"><a href="contact.php" class="item-anchor">Liên Hệ</a></li>
          </ul>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="footer-menu footer-menu-003">
          <h5 class="widget-title text-uppercase mb-4">Thông Tin &amp; Trợ Giúp</h5>
          <ul class="menu-list list-unstyled text-uppercase border-animation-left fs-6">
            <li class="menu-item"><a href="#" class="item-anchor">Trả hàng &amp; Đổi hàng</a></li>
            <li class="menu-item"><a href="#" class="item-anchor">Vận chuyển &amp; Giao hàng</a></li>
            <li class="menu-item"><a href="#" class="item-anchor">Câu hỏi thường gặp</a></li>
          </ul>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="footer-menu footer-menu-004">
          <h5 class="widget-title text-uppercase mb-4">Liên Hệ Với Chúng Tôi</h5>
          <p>Có câu hỏi? <a href="mailto:luongducthai2005@gmail.com" class="item-anchor">luongducthai2005@gmail.com</a></p>
          <p>Hỗ trợ: <a href="tel:0818016489" class="item-anchor">0818016489</a></p>
        </div>
      </div>
    </div>
  </div>
  <div class="border-top py-4">
    <div class="container">
      <div class="row">
        <div class="col-md-6 d-flex flex-wrap">
          <div class="shipping"><span>Giao hàng với:</span><img src="images/arct-icon.png" alt="icon"><img src="images/dhl-logo.png" alt="icon"></div>
          <div class="payment-option"><span>Thanh toán:</span><img src="images/visa-card.png" alt="card"><img src="images/paypal-card.png" alt="card"><img src="images/master-card.png" alt="card"></div>
        </div>
      </div>
    </div>
  </div>
</footer>

<script src="js/jquery.min.js"></script>
<script src="js/plugins.js"></script>
<script src="js/SmoothScroll.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
<script src="js/products.js"></script>
<script src="js/store.js"></script>
<script src="js/script.min.js"></script>
<script src="js/chatbot.js"></script>

<script>
(function() {
  /* ====================================================
     ĐỌC PARAMS & LOAD SẢN PHẨM
     ==================================================== */
  const params   = new URLSearchParams(window.location.search);
  const productId = parseInt(params.get('id')) || 1;
  const product   = getProductById(productId);

  if (!product) {
    document.getElementById('product-detail-content').innerHTML = `
      <div class="col-12 text-center py-5">
        <h3>Không tìm thấy sản phẩm</h3>
        <a href="shop.php" class="btn btn-dark mt-3">Quay lại cửa hàng</a>
      </div>`;
    return;
  }

  /* ---------- Cập nhật <title> & meta ---------- */
  document.getElementById('page-title').textContent = product.name + ' - Luôn Vui Tươi';
  document.getElementById('page-desc').setAttribute('content', product.shortDesc);
  document.getElementById('breadcrumb-product').textContent = product.name;

  /* ---------- Build HTML chi tiết sản phẩm ---------- */
  const badgeHTML = product.badge
    ? `<span class="product-badge${product.badge === 'sale' ? ' badge-sale-detail' : ' badge-new-detail'}">${product.badgeLabel}</span>`
    : '';

  const priceHTML = product.originalPrice
    ? `<span class="old-price me-2" style="font-size:1.1rem;">${formatPrice(product.originalPrice)}</span><span class="fw-bold" style="font-size:1.5rem;">${formatPrice(product.price)}</span>`
    : `<span class="fw-bold" style="font-size:1.5rem;">${formatPrice(product.price)}</span>`;

  const colorsHTML = product.colors.map(c => `
    <div class="color-swatch${c.active ? ' active' : ''}" style="background:${c.hex};" title="${c.name}" data-color="${c.name}"></div>
  `).join('');

  const sizesHTML = product.sizes.map(s => `
    <button class="size-btn${s === product.defaultSize ? ' active' : ''}">${s}</button>
  `).join('');

  const featuresHTML = product.features.map(f => `<li>✓ ${f}</li>`).join('');
  const longDescHTML = product.longDesc.map(p => `<p>${p}</p>`).join('');

  // Thumbnails
  const thumbsHTML = product.images.map(img => `
    <div class="swiper-slide"><img src="${img}" alt="${product.name}"></div>
  `).join('');

  // Large images
  const largeHTML = product.images.map(img => `
    <div class="swiper-slide"><img src="${img}" alt="${product.name}"></div>
  `).join('');

  // Review mẫu
  const sampleReviews = [
    { name: 'Nguyễn Thị Mai', date: '15/03/2025', rating: 5, text: '"Sản phẩm rất đẹp, vải mịn và co giãn tốt. Form dáng chuẩn, rất hài lòng!"' },
    { name: 'Trần Thị Loan', date: '02/03/2025', rating: 4, text: '"Màu sắc đúng như hình, giao hàng nhanh. Chỉ tiếc size hơi nhỏ so với thông thường."' },
    { name: 'Lê Văn Hùng', date: '20/02/2025', rating: product.rating, text: '"Chất lượng tốt so với giá tiền. Sẽ ủng hộ cửa hàng lần sau!"' }
  ];
  const reviewsHTML = sampleReviews.map(r => `
    <div class="mb-3 border-bottom pb-3">
      <div class="star-rating mb-1">${renderStars(r.rating)}</div>
      <strong>${r.name}</strong> <span style="color:#aaa; font-size:0.8rem;">- ${r.date}</span>
      <p class="mb-0 mt-1" style="font-size:0.9rem;">${r.text}</p>
    </div>
  `).join('');

  const isLiked = WishlistManager.has(productId);

  document.getElementById('product-detail-content').innerHTML = `
    <!-- Gallery -->
    <div class="col-lg-6">
      <div class="row g-3">
        <!-- Thumbnails -->
        <div class="col-lg-2 col-12 order-lg-1 order-2">
          <div class="swiper product-thumbnail-slider">
            <div class="swiper-wrapper">${thumbsHTML}</div>
          </div>
        </div>
        <!-- Ảnh chính -->
        <div class="col-lg-10 col-12 order-lg-2 order-1">
          <div class="swiper product-large-slider">
            <div class="swiper-wrapper">${largeHTML}</div>
            <div class="swiper-pagination"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Thông tin sản phẩm -->
    <div class="col-lg-6 sticky-info">
      ${badgeHTML}
      <h1 class="element-title text-uppercase" style="font-size:1.8rem; margin:0.5rem 0;">${product.name}</h1>

      <!-- Đánh giá -->
      <div class="d-flex align-items-center mb-3">
        <div class="star-rating">${renderStars(product.rating)}</div>
        <span class="review-count">(${product.reviewCount} đánh giá)</span>
      </div>

      <!-- Giá -->
      <div class="product-price mb-4">${priceHTML}</div>

      <p class="mb-4">${product.shortDesc}</p>

      <div class="product-divider"></div>

      <!-- Màu sắc -->
      <div class="mb-3">
        <div class="size-label">Màu Sắc: <strong id="selected-color-label" style="color:#111;">${product.colors[0].name}</strong></div>
        <div class="d-flex gap-2 mt-2" id="color-swatches">${colorsHTML}</div>
      </div>

      <div class="product-divider"></div>

      <!-- Kích cỡ -->
      <div class="mb-4 mt-3">
        <div class="size-label d-flex justify-content-between">
          <span>Kích Cỡ: <strong id="selected-size-label" style="color:#111;">${product.defaultSize}</strong></span>
          <a href="#" style="font-size:0.75rem; color:#8f8f8f; text-decoration:underline;">Hướng dẫn chọn size</a>
        </div>
        <div class="size-options mt-2" id="size-options">${sizesHTML}</div>
      </div>

      <!-- Số lượng + Thêm giỏ hàng -->
      <div class="d-flex gap-3 mb-4 flex-wrap">
        <div class="qty-wrapper product-qty">
          <button class="qty-btn quantity-left-minus">−</button>
          <input type="number" id="quantity" class="qty-input" value="1" min="1">
          <button class="qty-btn quantity-right-plus">+</button>
        </div>
        <button class="btn-add-to-cart flex-grow-1" id="btn-add-to-cart">Thêm Vào Giỏ Hàng</button>
      </div>
      <div class="d-flex gap-3 mb-4">
        <button class="btn-wishlist-outline d-flex align-items-center gap-2 w-100 justify-content-center" id="btn-wishlist"
          style="color:${isLiked ? '#e74c3c' : ''};">
          <svg width="18" height="18" viewBox="0 0 24 24"><use xlink:href="#heart"></use></svg>
          <span id="wishlist-btn-text">${isLiked ? 'Đã Yêu Thích ♥' : 'Thêm vào Yêu Thích'}</span>
        </button>
      </div>

      <!-- Bảng thông tin -->
      <div class="product-divider"></div>
      <table class="table table-borderless table-sm mt-3" style="font-size:0.85rem;">
        <tr><td class="text-uppercase" style="color:#aaa; width:120px;">SKU</td><td>${product.sku}</td></tr>
        <tr><td class="text-uppercase" style="color:#aaa;">Danh Mục</td><td><a href="shop.html?category=${product.category}">${product.categoryLabel}</a></td></tr>
        <tr><td class="text-uppercase" style="color:#aaa;">Chất Liệu</td><td>${product.material}</td></tr>
        <tr><td class="text-uppercase" style="color:#aaa;">Chia Sẻ</td>
          <td>
            <a href="#" class="text-secondary me-2"><svg width="18" height="18" viewBox="0 0 15 15"><use xlink:href="#facebook"></use></svg></a>
            <a href="#" class="text-secondary me-2"><svg width="18" height="18" viewBox="0 0 15 15"><use xlink:href="#twitter"></use></svg></a>
            <a href="#" class="text-secondary"><svg width="18" height="18" viewBox="0 0 15 15"><use xlink:href="#pinterest"></use></svg></a>
          </td>
        </tr>
      </table>

      <!-- Accordion -->
      <div class="product-accordion accordion mt-3" id="productAccordion">
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDesc">Mô Tả Chi Tiết</button>
          </h2>
          <div id="collapseDesc" class="accordion-collapse collapse show" data-bs-parent="#productAccordion">
            <div class="accordion-body">
              ${longDescHTML}
              <ul class="list-unstyled mt-2">${featuresHTML}</ul>
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseShip">Vận Chuyển &amp; Đổi Trả</button>
          </h2>
          <div id="collapseShip" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
            <div class="accordion-body">
              <p>Miễn phí vận chuyển cho đơn hàng trên $80. Giao hàng trong vòng 3-5 ngày làm việc. Đổi trả miễn phí trong vòng 30 ngày kể từ ngày nhận hàng.</p>
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseReviews">Đánh Giá (${product.reviewCount})</button>
          </h2>
          <div id="collapseReviews" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
            <div class="accordion-body">${reviewsHTML}</div>
          </div>
        </div>
      </div>
    </div>
  `;

  /* ====================================================
     RENDER SẢN PHẨM LIÊN QUAN
     ==================================================== */
  const relatedProducts = getRelatedProducts(product);
  const relatedContainer = document.getElementById('related-products-swiper');
  if (relatedContainer && relatedProducts.length) {
    relatedContainer.innerHTML = relatedProducts.map(rp => {
      const priceHtml = rp.originalPrice
        ? `<span style="text-decoration:line-through; color:#999; font-size:0.85rem; margin-right:6px;">${formatPrice(rp.originalPrice)}</span>${formatPrice(rp.price)}`
        : formatPrice(rp.price);
      return `
        <div class="swiper-slide">
          <div class="product-item image-zoom-effect link-effect">
            <div class="image-holder">
              <a href="product.php?id=${rp.id}"><img src="${rp.images[0]}" alt="${rp.name}" class="product-image img-fluid"></a>
              <button class="btn-icon btn-wishlist related-wishlist-btn" data-id="${rp.id}"
                style="color:${WishlistManager.has(rp.id) ? '#e74c3c' : ''};" title="${WishlistManager.has(rp.id) ? 'Bỏ yêu thích' : 'Thêm vào yêu thích'}">
                <svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#heart"></use></svg>
              </button>
              <div class="product-content">
                <h5 class="text-uppercase fs-5 mt-3"><a href="product.php?id=${rp.id}">${rp.name}</a></h5>
                <a href="product.php?id=${rp.id}" class="text-decoration-none" data-after="Thêm vào giỏ"><span>${priceHtml}</span></a>
              </div>
            </div>
          </div>
        </div>`;
    }).join('');
  }

  /* ====================================================
     EVENTS SAU KHI RENDER
     ==================================================== */
  // Chọn màu
  document.addEventListener('click', function(e) {
    if (e.target.classList.contains('color-swatch')) {
      document.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('active'));
      e.target.classList.add('active');
      const label = document.getElementById('selected-color-label');
      if (label) label.textContent = e.target.dataset.color;
    }
    // Chọn size
    if (e.target.classList.contains('size-btn') && e.target.closest('#size-options')) {
      e.target.closest('#size-options').querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
      e.target.classList.add('active');
      const label = document.getElementById('selected-size-label');
      if (label) label.textContent = e.target.textContent;
    }
  });

  // Quantity buttons
  document.addEventListener('click', function(e) {
    const qtyInput = document.getElementById('quantity');
    if (!qtyInput) return;
    if (e.target.classList.contains('quantity-right-plus')) {
      qtyInput.value = parseInt(qtyInput.value || 1) + 1;
    }
    if (e.target.classList.contains('quantity-left-minus')) {
      const v = parseInt(qtyInput.value || 1);
      if (v > 1) qtyInput.value = v - 1;
    }
  });

  // Thêm vào giỏ
  document.addEventListener('click', function(e) {
    if (e.target.id === 'btn-add-to-cart' || e.target.closest('#btn-add-to-cart')) {
      const qty = parseInt(document.getElementById('quantity')?.value || 1);
      const size = document.querySelector('#size-options .size-btn.active')?.textContent || product.defaultSize;
      const colorEl = document.querySelector('#color-swatches .color-swatch.active');
      const color = colorEl?.dataset.color || product.colors[0]?.name;
      CartManager.add(productId, qty, size, color);
    }
  });

  // Yêu thích
  const wishBtn = document.getElementById('btn-wishlist');
  if (wishBtn) {
    wishBtn.addEventListener('click', function() {
      const added = WishlistManager.toggle(productId);
      this.style.color = added ? '#e74c3c' : '';
      const txt = document.getElementById('wishlist-btn-text');
      if (txt) txt.textContent = added ? 'Đã Yêu Thích ♥' : 'Thêm vào Yêu Thích';
    });
  }

  // Yêu thích sản phẩm liên quan
  document.addEventListener('click', function(e) {
    const btn = e.target.closest('.related-wishlist-btn');
    if (!btn) return;
    const rid = parseInt(btn.dataset.id);
    const added = WishlistManager.toggle(rid);
    btn.style.color = added ? '#e74c3c' : '';
    btn.title = added ? 'Bỏ yêu thích' : 'Thêm vào yêu thích';
  });

  /* ====================================================
     KHỞI TẠO SWIPER
     ==================================================== */
  document.addEventListener('DOMContentLoaded', function() {}, true); // no-op

  // Chạy swiper sau khi nội dung đã render (dùng setTimeout nhỏ)
  setTimeout(function() {
    // Swiper thumbnail
    const thumbSwiper = new Swiper('.product-thumbnail-slider', {
      direction: 'vertical',
      slidesPerView: 4,
      spaceBetween: 10,
      breakpoints: {
        0: { direction: 'horizontal' },
        992: { direction: 'vertical' }
      }
    });

    // Swiper ảnh lớn
    const mainSwiper = new Swiper('.product-large-slider', {
      spaceBetween: 10,
      pagination: { el: '.product-large-slider .swiper-pagination', clickable: true },
      thumbs: { swiper: thumbSwiper }
    });

    // Swiper sản phẩm liên quan
    new Swiper('.product-swiper', {
      slidesPerView: 1.2,
      spaceBetween: 20,
      breakpoints: {
        576: { slidesPerView: 2 },
        992: { slidesPerView: 3 },
        1200: { slidesPerView: 4 }
      },
      pagination: { el: '.product-swiper .swiper-pagination', clickable: true },
      navigation: {
        nextEl: '.icon-arrow-right',
        prevEl: '.icon-arrow-left'
      }
    });
  }, 150);

})();
</script>
</body>
</html>

