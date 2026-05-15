<?php
session_start();
require_once 'connect.php';

// Lọc theo category
$category = trim($_GET['category'] ?? '');
$allowed = ['men','women','accessories'];

if ($category && in_array($category, $allowed)) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category_name = ? ORDER BY id DESC");
    $stmt->execute([$category]);
} else {
    $category = '';
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
}
$products = $stmt->fetchAll();
$total = count($products);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <title>Cửa Hàng - Luôn Vui Tươi</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Khám phá bộ sưu tập thời trang đầy đủ của chúng tôi - Đồ Nam, Đồ Nữ, Phụ Kiện">
  <meta name="author" content="LuonVuiTuoi">
  <meta name="keywords" content="cửa hàng thời trang, mua sắm, đồ nam, đồ nữ, phụ kiện">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="css/vendor.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
  <link rel="stylesheet" type="text/css" href="style.css">
  <link rel="stylesheet" type="text/css" href="css/shop.css">
  <!-- MỚI -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
</head>

<body class="shop-page">
  <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
    <defs>
      <symbol xmlns="http://www.w3.org/2000/svg" id="instagram" viewBox="0 0 15 15">
        <path fill="none" stroke="currentColor"
          d="M11 3.5h1M4.5.5h6a4 4 0 0 1 4 4v6a4 4 0 0 1-4 4h-6a4 4 0 0 1-4-4v-6a4 4 0 0 1 4-4Zm3 10a3 3 0 1 1 0-6a3 3 0 0 1 0 6Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="facebook" viewBox="0 0 15 15">
        <path fill="none" stroke="currentColor"
          d="M7.5 14.5a7 7 0 1 1 0-14a7 7 0 0 1 0 14Zm0 0v-8a2 2 0 0 1 2-2h.5m-5 4h5" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="twitter" viewBox="0 0 15 15">
        <path fill="currentColor"
          d="m14.478 1.5l.5-.033a.5.5 0 0 0-.871-.301l.371.334Zm-.498 2.959a.5.5 0 1 0-1 0h1Zm-6.49.082h-.5h.5Zm0 .959h.5h-.5Zm-6.99 7V12a.5.5 0 0 0-.278.916L.5 12.5Zm.998-11l.469-.175a.5.5 0 0 0-.916-.048l.447.223Zm3.994 9l.354.353a.5.5 0 0 0-.195-.827l-.159.474Zm7.224-8.027l-.37.336l.18.199l.265-.04l-.075-.495Zm1.264-.94c.051.778.003 1.25-.123 1.606c-.122.345-.336.629-.723 1l.692.722c.438-.42.776-.832.974-1.388c.193-.546.232-1.178.177-2.006l-.998.066Zm0 3.654V4.46h-1v.728h1Zm-6.99-.646V5.5h1v-.959h-1Zm0 .959V6h1v-.5h-1ZM10.525 1a3.539 3.539 0 0 0-3.537 3.541h1A2.539 2.539 0 0 1 10.526 2V1Zm2.454 4.187C12.98 9.503 9.487 13 5.18 13v1c4.86 0 8.8-3.946 8.8-8.813h-1ZM1.03 1.675C1.574 3.127 3.614 6 7.49 6V5C4.174 5 2.421 2.54 1.966 1.325l-.937.35Zm.021-.398C.004 3.373-.157 5.407.604 7.139c.759 1.727 2.392 3.055 4.73 3.835l.317-.948c-2.155-.72-3.518-1.892-4.132-3.29c-.612-1.393-.523-3.11.427-5.013l-.895-.446Zm4.087 8.87C4.536 10.75 2.726 12 .5 12v1c2.566 0 4.617-1.416 5.346-2.147l-.708-.706Zm7.949-8.009A3.445 3.445 0 0 0 10.526 1v1c.721 0 1.37.311 1.82.809l.74-.671Zm-.296.83a3.513 3.513 0 0 0 2.06-1.134l-.744-.668a2.514 2.514 0 0 1-1.466.813l.15.989ZM.222 12.916C1.863 14.01 3.583 14 5.18 14v-1c-1.63 0-3.048-.011-4.402-.916l-.556.832Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="heart" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M20.16 4.61A6.27 6.27 0 0 0 12 4a6.27 6.27 0 0 0-8.16 9.48l7.45 7.45a1 1 0 0 0 1.42 0l7.45-7.45a6.27 6.27 0 0 0 0-8.87Zm-1.41 7.46L12 18.81l-6.75-6.74a4.28 4.28 0 0 1 3-7.3a4.25 4.25 0 0 1 3 1.25a1 1 0 0 0 1.42 0a4.27 4.27 0 0 1 6 6.05Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="cart" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M8.5 19a1.5 1.5 0 1 0 1.5 1.5A1.5 1.5 0 0 0 8.5 19ZM19 16H7a1 1 0 0 1 0-2h8.491a3.013 3.013 0 0 0 2.885-2.176l1.585-5.55A1 1 0 0 0 19 5H6.74a3.007 3.007 0 0 0-2.82-2H3a1 1 0 0 0 0 2h.921a1.005 1.005 0 0 1 .962.725l.155.545v.005l1.641 5.742A3 3 0 0 0 7 18h12a1 1 0 0 0 0-2Zm-1.326-9l-1.22 4.274a1.005 1.005 0 0 1-.963.726H8.754l-.255-.892L7.326 7ZM16.5 19a1.5 1.5 0 1 0 1.5 1.5a1.5 1.5 0 0 0-1.5-1.5Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="search" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M21.71 20.29L18 16.61A9 9 0 1 0 16.61 18l3.68 3.68a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.39ZM11 18a7 7 0 1 1 7-7a7 7 0 0 1-7 7Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="arrow-left" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M17 11H9.41l3.3-3.29a1 1 0 1 0-1.42-1.42l-5 5a1 1 0 0 0-.21.33a1 1 0 0 0 0 .76a1 1 0 0 0 .21.33l5 5a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.42L9.41 13H17a1 1 0 0 0 0-2Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="arrow-right" viewBox="0 0 24 24">
        <path fill="currentColor"
          d="M17.92 11.62a1 1 0 0 0-.21-.33l-5-5a1 1 0 0 0-1.42 1.42l3.3 3.29H7a1 1 0 0 0 0 2h7.59l-3.3 3.29a1 1 0 0 0 0 1.42a1 1 0 0 0 1.42 0l5-5a1 1 0 0 0 .21-.33a1 1 0 0 0 0-.76Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="star-solid" viewBox="0 0 15 15">
        <path fill="currentColor"
          d="M7.953 3.788a.5.5 0 0 0-.906 0L6.08 5.85l-2.154.33a.5.5 0 0 0-.283.843l1.574 1.613l-.373 2.284a.5.5 0 0 0 .736.518l1.92-1.063l1.921 1.063a.5.5 0 0 0 .736-.519l-.373-2.283l1.574-1.613a.5.5 0 0 0-.283-.844L8.921 5.85l-.968-2.062Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="youtube" viewBox="0 0 15 15">
        <path fill="currentColor"
          d="m1.61 12.738l-.104.489l.105-.489Zm11.78 0l.104.489l-.105-.489Zm0-10.476l.104-.489l-.105.489Zm-11.78 0l.106.489l-.105-.489ZM6.5 5.5l.277-.416A.5.5 0 0 0 6 5.5h.5Zm0 4H6a.5.5 0 0 0 .777.416L6.5 9.5Zm3-2l.277.416a.5.5 0 0 0 0-.832L9.5 7.5ZM0 3.636v7.728h1V3.636H0Zm15 7.728V3.636h-1v7.728h1ZM1.506 13.227c3.951.847 8.037.847 11.988 0l-.21-.978a27.605 27.605 0 0 1-11.568 0l-.21.978ZM13.494 1.773a28.606 28.606 0 0 0-11.988 0l.21.978a27.607 27.607 0 0 1 11.568 0l.21-.978ZM15 3.636c0-.898-.628-1.675-1.506-1.863l-.21.978c.418.09.716.458.716.885h1Zm-1 7.728a.905.905 0 0 1-.716.885l.21.978A1.905 1.905 0 0 0 15 11.364h-1Zm-14 0c0 .898.628 1.675 1.506 1.863l.21-.978A.905.905 0 0 1 1 11.364H0Zm1-7.728c0-.427.298-.796.716-.885l-.21-.978A1.905 1.905 0 0 0 0 3.636h1ZM6 5.5v4h1v-4H6Zm.777 4.416l3-2l-.554-.832l-3 2l.554.832Zm3-2.832l-3-2l-.554.832l3 2l.554-.832Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="pinterest" viewBox="0 0 15 15">
        <path fill="none" stroke="currentColor"
          d="m4.5 13.5l3-7m-3.236 3a2.989 2.989 0 0 1-.764-2V7A3.5 3.5 0 0 1 7 3.5h1A3.5 3.5 0 0 1 11.5 7v.5a3 3 0 0 1-3 3a2.081 2.081 0 0 1-1.974-1.423L6.5 9m1 5.5a7 7 0 1 1 0-14a7 7 0 0 1 0 14Z" />
      </symbol>
      <symbol xmlns="http://www.w3.org/2000/svg" id="user" viewBox="0 0 24 24">
        <path fill="currentColor" d="M15.71 12.71a6 6 0 1 0-7.42 0a10 10 0 0 0-6.22 8.18a1 1 0 0 0 2 .22a8 8 0 0 1 15.9 0a1 1 0 0 0 1 .89h.11a1 1 0 0 0 .88-1.1a10 10 0 0 0-6.25-8.19ZM12 12a4 4 0 1 1 4-4a4 4 0 0 1-4 4Z" />
      </symbol>
    </defs>
  </svg>

  <div class="preloader text-white fs-6 text-uppercase overflow-hidden"></div>

  <div class="search-popup">
    <div class="search-popup-container">
      <form role="search" method="get" class="form-group" action="">
        <input type="search" id="search-form" class="form-control border-0 border-bottom"
          placeholder="Nhập và nhấn enter" value="" name="s" />
        <button type="submit" class="search-submit border-0 position-absolute bg-white"
          style="top: 15px;right: 15px;"><svg class="search" width="24" height="24">
            <use xlink:href="#search"></use>
          </svg></button>
      </form>
    </div>
  </div>

  <div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasCart" aria-labelledby="My Cart">
    <div class="offcanvas-header justify-content-center">
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="order-md-last">
        <h4 class="d-flex justify-content-between align-items-center mb-3">
          <span class="text-primary">Giỏ hàng của bạn</span>
          <span class="badge bg-primary rounded-pill">0</span>
        </h4>
        <button class="w-100 btn btn-primary btn-lg" type="submit">Tiếp tục Thanh toán</button>
      </div>
    </div>
  </div>

  <nav class="navbar navbar-expand-lg bg-light text-uppercase fs-6 p-3 border-bottom align-items-center">
    <div class="container-fluid">
      <div class="row justify-content-between align-items-center w-100">
        <div class="col-auto">
          <a class="navbar-brand text-white" href="index.php">
            <svg width="112" height="45" viewBox="0 0 112 45" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M30 10 H36 V30 H50 V36 H30 V10 Z" fill="#111111" />
              <path d="M52 10 H59 L68 31 L77 10 H84 L71 36 H65 L52 10 Z" fill="#111111" />
            </svg>
          </a>
        </div>
        <div class="col-auto">
          <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
            aria-controls="offcanvasNavbar">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar"
            aria-labelledby="offcanvasNavbarLabel">
            <div class="offcanvas-header">
              <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Menu</h5>
              <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
              <ul class="navbar-nav justify-content-end flex-grow-1 gap-1 gap-md-5 pe-3">
                <li class="nav-item"><a class="nav-link" href="index.php">Trang Chủ</a></li>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle active" href="shop.php" id="dropdownShop"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Cửa Hàng</a>
                  <ul class="dropdown-menu list-unstyled" aria-labelledby="dropdownShop">
                    <li><a href="shop.html?category=all" class="dropdown-item item-anchor">Tất Cả Sản Phẩm</a></li>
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
              <a href="#" class="text-uppercase mx-3" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart"
                aria-controls="offcanvasCart">Giỏ hàng <span class="cart-count">(0)</span></a>
            </li>
            <li class="d-none d-lg-block">
              <a href="login.php" class="text-uppercase mx-3" id="navbar-login-btn">Đăng nhập</a>
            </li>
            <li class="d-lg-none">
              <a href="#" class="mx-2"><svg width="24" height="24" viewBox="0 0 24 24">
                  <use xlink:href="#heart"></use>
                </svg></a>
            </li>
            <li class="d-lg-none">
              <a href="#" class="mx-2" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart"
                aria-controls="offcanvasCart"><svg width="24" height="24" viewBox="0 0 24 24">
                  <use xlink:href="#cart"></use>
                </svg></a>
            </li>
            <li class="d-lg-none">
              <a href="login.php" class="mx-2"><svg width="24" height="24" viewBox="0 0 24 24">
                  <use xlink:href="#user"></use>
                </svg></a>
            </li>
            <li class="search-box mx-2">
              <a href="#search" class="search-button"><svg width="24" height="24" viewBox="0 0 24 24">
                  <use xlink:href="#search"></use>
                </svg></a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </nav>

  <!-- Page Hero / Breadcrumb -->
  <section class="page-hero">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-2">
          <li class="breadcrumb-item"><a href="index.php">Trang Chủ</a></li>
          <li class="breadcrumb-item active" aria-current="page">Cửa Hàng</li>
        </ol>
      </nav>
      <h1 class="section-title mt-2" style="font-size:2.5rem;">Cửa Hàng</h1>
    </div>
  </section>

  <!-- Shop Content -->
  <section class="shop-section py-5">
    <div class="container">
      <div class="row">

        <!-- Sidebar -->
        <div class="col-lg-3 col-md-4 shop-sidebar mb-5">

          <!-- Category Filter -->
          <div class="widget mb-4">
            <h6 class="widget-title">Danh Mục</h6>
            <ul class="filter-list">
              <li><a href="#" class="active" data-filter="all">Tất Cả <span>(10)</span></a></li>
              <li><a href="#" data-filter="men">Đồ Nam <span>(3)</span></a></li>
              <li><a href="#" data-filter="women">Đồ Nữ <span>(6)</span></a></li>
              <li><a href="#" data-filter="accessories">Phụ Kiện &amp; Trang Sức <span>(1)</span></a></li>
            </ul>
          </div>

          <hr>

          <!-- Price Filter -->
          <div class="widget mb-4 mt-4">
            <h6 class="widget-title">Lọc Theo Giá</h6>
            <div class="price-range-wrapper mt-3">
              <input type="range" min="0" max="200" value="150" id="priceRange" class="form-range">
              <div class="d-flex justify-content-between mt-2">
                <span class="fs-6" style="color:#111;">$0</span>
                <span class="fs-6" id="priceValue" style="color:#111;">$150</span>
              </div>
            </div>
          </div>

          <hr>

          <!-- Color Filter -->
          <div class="widget mb-4 mt-4">
            <h6 class="widget-title">Màu Sắc</h6>
            <div class="d-flex flex-wrap gap-2 mt-3">
              <div style="width:28px;height:28px;background:#111;border-radius:50%;cursor:pointer;" title="Đen"></div>
              <div
                style="width:28px;height:28px;background:#fff;border:1px solid #ccc;border-radius:50%;cursor:pointer;"
                title="Trắng"></div>
              <div style="width:28px;height:28px;background:#8C907E;border-radius:50%;cursor:pointer;" title="Xanh rêu">
              </div>
              <div style="width:28px;height:28px;background:#c2a57e;border-radius:50%;cursor:pointer;" title="Nâu">
              </div>
              <div style="width:28px;height:28px;background:#d4a5a5;border-radius:50%;cursor:pointer;"
                title="Hồng nhạt"></div>
              <div style="width:28px;height:28px;background:#2c3e50;border-radius:50%;cursor:pointer;"
                title="Xanh navy"></div>
            </div>
          </div>

          <hr>

          <!-- Size Filter -->
          <div class="widget mb-4 mt-4">
            <h6 class="widget-title">Kích Cỡ</h6>
            <div class="d-flex flex-wrap gap-2 mt-3">
              <button class="filter-btn">XS</button>
              <button class="filter-btn active">S</button>
              <button class="filter-btn">M</button>
              <button class="filter-btn">L</button>
              <button class="filter-btn">XL</button>
              <button class="filter-btn">XXL</button>
            </div>
          </div>

        </div>

        <!-- Product Grid -->
        <div class="col-lg-9 col-md-8">

          <!-- Toolbar -->
          <div class="shop-toolbar d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="product-count">Hiển thị <?= $total ?> sản phẩm</span>
            <div class="d-flex align-items-center gap-3">
              <select id="sort-select" class="form-select form-select-sm" style="width:auto;">
                <option>Mặc định</option>
                <option>Giá: Thấp đến Cao</option>
                <option>Giá: Cao đến Thấp</option>
                <option>Mới Nhất</option>
                <option>Bán Chạy Nhất</option>
              </select>
            </div>
          </div>

          <!-- Products từ Database -->
          <div class="row product-grid">

            <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5">
              <p class="text-muted">Không tìm thấy sản phẩm nào.</p>
            </div>
            <?php else: foreach($products as $p): ?>
            <div class="col-sm-6 col-lg-4" data-category="<?= htmlspecialchars($p['category_name']) ?>">
              <div class="product-item image-zoom-effect">
                <div class="image-holder">
                  <?php if ($p['old_price']): ?>
                  <span class="badge-sale">Sale</span>
                  <?php endif; ?>
                  <a href="product.php?id=<?= $p['id'] ?>">
                    <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="img-fluid">
                  </a>
                  <a href="#" class="btn-wishlist" data-pid="<?= $p['id'] ?>">
                    <svg width="18" height="18" viewBox="0 0 24 24"><use xlink:href="#heart"></use></svg>
                  </a>
                  <div class="add-to-cart-overlay">Thêm vào giỏ hàng</div>
                </div>
                <div class="product-content mt-3">
                  <div class="star-rating mb-1">
                    <?php for($s=0;$s<5;$s++): ?>
                    <svg width="13" height="13" viewBox="0 0 15 15"><use xlink:href="#star-solid"></use></svg>
                    <?php endfor; ?>
                  </div>
                  <h5 class="text-uppercase fs-6 mb-1">
                    <a href="product.php?id=<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></a>
                  </h5>
                  <div class="price">
                    <?php if ($p['old_price']): ?>
                    <span class="old-price"><?= number_format($p['old_price'],0,',','.') ?>đ</span>
                    <?php endif; ?>
                    <?= number_format($p['price'],0,',','.') ?>đ
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; endif; ?>

          </div><!-- end row product-grid -->
          </div><!-- end row product-grid -->

          <!-- Pagination -->
          <div class="pagination-wrapper d-flex justify-content-center">
            <nav aria-label="Page navigation">
              <ul class="pagination">
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link" href="#">
                    <svg width="16" height="16" viewBox="0 0 24 24">
                      <use xlink:href="#arrow-right"></use>
                    </svg>
                  </a></li>
              </ul>
            </nav>
          </div>

        </div><!-- end col product grid -->
      </div><!-- end row -->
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
                <path d="M30 10 H36 V30 H50 V36 H30 V10 Z" fill="#111111" />
                <path d="M52 10 H59 L68 31 L77 10 H84 L71 36 H65 L52 10 Z" fill="#111111" />
              </svg>
            </div>
            <p>Sứ mệnh của chúng tôi là mang đến cho bạn những trải nghiệm mua sắm tuyệt vời nhất, với những sản phẩm
              chất lượng cao và dịch vụ chu đáo.</p>
            <div class="social-links">
              <ul class="list-unstyled d-flex flex-wrap gap-3">
                <li><a href="#" class="text-secondary"><svg width="24" height="24" viewBox="0 0 24 24">
                      <use xlink:href="#facebook"></use>
                    </svg></a></li>
                <li><a href="#" class="text-secondary"><svg width="24" height="24" viewBox="0 0 24 24">
                      <use xlink:href="#twitter"></use>
                    </svg></a></li>
                <li><a href="#" class="text-secondary"><svg width="24" height="24" viewBox="0 0 24 24">
                      <use xlink:href="#youtube"></use>
                    </svg></a></li>
                <li><a href="#" class="text-secondary"><svg width="24" height="24" viewBox="0 0 24 24">
                      <use xlink:href="#pinterest"></use>
                    </svg></a></li>
                <li><a href="#" class="text-secondary"><svg width="24" height="24" viewBox="0 0 24 24">
                      <use xlink:href="#instagram"></use>
                    </svg></a></li>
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
            <p>Bạn có bất kỳ câu hỏi hoặc góp ý nào không? <a href="mailto:luongducthai2005@gmail.com"
                class="item-anchor">luongducthai2005@gmail.com</a></p>
            <p>Bạn cần hỗ trợ? Hãy gọi cho chúng tôi. <a href="tel:0818016489" class="item-anchor">0818016489</a></p>
          </div>
        </div>
      </div>
    </div>
    <div class="border-top py-4">
      <div class="container">
        <div class="row">
          <div class="col-md-6 d-flex flex-wrap">
            <div class="shipping">
              <span>Chúng tôi giao hàng với:</span>
              <img src="images/arct-icon.png" alt="icon">
              <img src="images/dhl-logo.png" alt="icon">
            </div>
            <div class="payment-option">
              <span>Tùy chọn thanh toán:</span>
              <img src="images/visa-card.png" alt="card">
              <img src="images/paypal-card.png" alt="card">
              <img src="images/master-card.png" alt="card">
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script src="js/jquery.min.js"></script>
  <script src="js/plugins.js"></script>
  <script src="js/SmoothScroll.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
  <script src="js/products.js"></script>
  <script src="js/store.js"></script>
  <script src="js/script.min.js"></script>
  <script src="js/chatbot.js"></script>
  <script>
    // ==========================================
    // Gận link ?id=X vào tất cả sản phẩm
    // ==========================================
    // Ánh xạ thứ tự product item trong grid với product ID
    const productIdMap = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

    document.querySelectorAll('.product-grid [data-category]').forEach((col, index) => {
      const pid = productIdMap[index];
      if (!pid) return;

      // Sửa tất cả link sản phẩm
      col.querySelectorAll('a[href="product.php"]').forEach(a => {
        a.href = 'product.html?id=' + pid;
      });

      // Gắn wishlist button
      const wishBtn = col.querySelector('.btn-wishlist');
      if (wishBtn) {
        wishBtn.dataset.productId = pid;
        // Cập nhật trạng thái ban đầu
        if (WishlistManager.has(pid)) {
          wishBtn.style.color = '#e74c3c';
          wishBtn.title = 'Bỏ yêu thích';
        }
        wishBtn.addEventListener('click', function(e) {
          e.preventDefault();
          const id = parseInt(this.dataset.productId);
          const added = WishlistManager.toggle(id);
          this.style.color = added ? '#e74c3c' : '';
          this.title = added ? 'Bỏ yêu thích' : 'Thêm vào yêu thích';
        });
      }

      // Gắn add-to-cart overlay
      const cartOverlay = col.querySelector('.add-to-cart-overlay');
      if (cartOverlay) {
        cartOverlay.style.cursor = 'pointer';
        cartOverlay.addEventListener('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          CartManager.add(pid, 1);
        });
      }
    });

    // ==========================================
    // Price range
    // ==========================================
    document.getElementById('priceRange').addEventListener('input', function () {
      document.getElementById('priceValue').textContent = '$' + this.value;
    });

    // Filter size buttons
    document.querySelectorAll('.filter-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        this.parentElement.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
      });
    });

    // Category filter with product show/hide
    document.querySelectorAll('.filter-list a').forEach(link => {
      link.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelectorAll('.filter-list a').forEach(l => l.classList.remove('active'));
        this.classList.add('active');
        const filter = this.getAttribute('data-filter');
        document.querySelectorAll('.product-grid [data-category]').forEach(item => {
          if (filter === 'all' || item.getAttribute('data-category') === filter) {
            item.style.display = '';
          } else {
            item.style.display = 'none';
          }
        });
      });
    });

    // Handle URL query param for category filtering on page load
    const urlParams = new URLSearchParams(window.location.search);
    const categoryParam = urlParams.get('category');
    const collectionParam = urlParams.get('collection');

    if (collectionParam === 'winter') {
      // ==========================================
      // CHẾ ĐỘ BỘ SƯU TẬP MÙA ĐÔNG
      // ==========================================
      // Đổi tiêu đề trang
      document.querySelector('.page-hero h1') && (document.querySelector('.page-hero h1').textContent = 'Bộ Sưu Tập Cổ Điển Mùa Đông');
      document.querySelectorAll('.page-hero .breadcrumb-item:last-child').forEach(el => el.textContent = 'Bộ Sưu Tập Cổ Điển Mùa Đông');

      // Ẩn sidebar filter (không cần khi xem collection riêng)
      const sidebar = document.querySelector('.col-lg-3.sidebar-col, .sidebar, [class*="sidebar"]');
      // Lấy vùng grid sản phẩm và render lại
      const productGrid = document.querySelector('.product-grid');
      if (productGrid && typeof PRODUCTS !== 'undefined') {
        const winterProducts = PRODUCTS.filter(p => p.collection === 'winter');
        productGrid.innerHTML = winterProducts.map(p => {
          const isOnSale   = p.originalPrice && p.originalPrice > p.price;
          const isNew      = p.badge === 'new';
          const badgeHTML  = isOnSale
            ? `<span class="badge-sale">Sale</span>`
            : isNew ? `<span class="badge-new">Mới</span>` : '';
          const priceHTML  = isOnSale
            ? `<span class="old-price">$${p.originalPrice.toFixed(2)}</span> $${p.price.toFixed(2)}`
            : `$${p.price.toFixed(2)}`;
          const stars = Array.from({length: 5}, (_, i) =>
            `<svg width="13" height="13" viewBox="0 0 15 15"><use xlink:href="${i < p.rating ? '#star-solid' : '#star-outline'}"></use></svg>`
          ).join('');
          return `
            <div class="col-sm-6 col-lg-4" data-category="${p.category}" data-product-id="${p.id}">
              <div class="product-item image-zoom-effect">
                <div class="image-holder">
                  ${badgeHTML}
                  <a href="product.html?id=${p.id}"><img src="${p.images[0]}" alt="${p.name}" class="img-fluid"></a>
                  <a href="#" class="btn-wishlist" data-product-id="${p.id}"><svg width="18" height="18" viewBox="0 0 24 24"><use xlink:href="#heart"></use></svg></a>
                  <div class="add-to-cart-overlay" data-product-id="${p.id}">Thêm vào giỏ hàng</div>
                </div>
                <div class="product-content mt-3">
                  <div class="star-rating mb-1">${stars}</div>
                  <h5 class="text-uppercase fs-6 mb-1"><a href="product.html?id=${p.id}">${p.name}</a></h5>
                  <div class="price">${priceHTML}</div>
                </div>
              </div>
            </div>`;
        }).join('');

        // Gắn sự kiện wishlist và add-to-cart cho sản phẩm mới render
        productGrid.querySelectorAll('.btn-wishlist').forEach(btn => {
          const pid = parseInt(btn.dataset.productId);
          if (WishlistManager.has(pid)) { btn.style.color = '#e74c3c'; }
          btn.addEventListener('click', function(e) {
            e.preventDefault();
            const id = parseInt(this.dataset.productId);
            const added = WishlistManager.toggle(id);
            this.style.color = added ? '#e74c3c' : '';
          });
        });
        productGrid.querySelectorAll('.add-to-cart-overlay').forEach(ov => {
          ov.style.cursor = 'pointer';
          ov.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            CartManager.add(parseInt(this.dataset.productId), 1);
          });
        });
      }
    } else if (categoryParam) {
      const matchLink = document.querySelector('.filter-list a[data-filter="' + categoryParam + '"]');
      if (matchLink) matchLink.click();
    }
  </script>
</body>

</html>


