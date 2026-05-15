<!DOCTYPE html>
<html lang="vi">

<head>
  <title>Danh Sách Yêu Thích - Luôn Vui Tươi</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Danh sách sản phẩm yêu thích của bạn tại Luôn Vui Tươi">
  <meta name="author" content="LuonVuiTuoi">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
  <link rel="stylesheet" type="text/css" href="css/vendor.css">
  <link rel="stylesheet" type="text/css" href="style.css">
  <link rel="stylesheet" type="text/css" href="css/shop.css">
  <!-- MỚI -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
  <style>
    /* ===== Wishlist Page Styles ===== */
    .wishlist-hero {
      padding: 40px 0 20px;
      border-bottom: 1px solid #f0f0f0;
    }
    .wishlist-hero h1 {
      font-size: 2.2rem;
      font-weight: 600;
      letter-spacing: 0.02em;
    }
    .wishlist-grid {
      min-height: 400px;
    }
    .wishlist-empty {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 80px 20px;
      text-align: center;
    }
    .wishlist-empty .empty-icon {
      width: 100px;
      height: 100px;
      background: #f8f8f8;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 24px;
      color: #ccc;
    }
    .wishlist-empty h4 {
      font-size: 1.3rem;
      font-weight: 600;
      color: #111;
      margin-bottom: 12px;
    }
    .wishlist-empty p {
      color: #888;
      font-size: 0.95rem;
      max-width: 320px;
      margin-bottom: 28px;
    }

    /* Product card remove button */
    .btn-remove-wish {
      position: absolute;
      top: 12px;
      left: 12px;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: rgba(255,255,255,0.92);
      border: none;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: #e74c3c;
      box-shadow: 0 2px 8px rgba(0,0,0,0.12);
      transition: background 0.2s, transform 0.2s;
      z-index: 2;
    }
    .btn-remove-wish:hover {
      background: #e74c3c;
      color: #fff;
      transform: scale(1.1);
    }

    /* Wishlist count badge in navbar */
    .wishlist-page-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    /* Heart filled animation */
    @keyframes heartPop {
      0%   { transform: scale(1); }
      50%  { transform: scale(1.35); }
      100% { transform: scale(1); }
    }
    .heart-pop { animation: heartPop 0.3s ease; }

    /* Summary bar */
    .wishlist-summary {
      background: #f9f9f9;
      border-radius: 10px;
      padding: 18px 24px;
      margin-bottom: 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
    }
    .wishlist-summary span { font-size: 0.9rem; color: #555; }
    .wishlist-summary strong { color: #111; }

    /* Move all to cart button */
    .btn-move-all {
      font-size: 0.85rem;
      padding: 8px 20px;
      letter-spacing: 0.05em;
    }
  </style>
</head>

<body class="shop-page">
  <!-- SVG Icons -->
  <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
    <defs>
      <symbol id="heart" viewBox="0 0 24 24">
        <path fill="currentColor" d="M20.16 4.61A6.27 6.27 0 0 0 12 4a6.27 6.27 0 0 0-8.16 9.48l7.45 7.45a1 1 0 0 0 1.42 0l7.45-7.45a6.27 6.27 0 0 0 0-8.87Zm-1.41 7.46L12 18.81l-6.75-6.74a4.28 4.28 0 0 1 3-7.3a4.25 4.25 0 0 1 3 1.25a1 1 0 0 0 1.42 0a4.27 4.27 0 0 1 6 6.05Z"/>
      </symbol>
      <symbol id="cart" viewBox="0 0 24 24">
        <path fill="currentColor" d="M8.5 19a1.5 1.5 0 1 0 1.5 1.5A1.5 1.5 0 0 0 8.5 19ZM19 16H7a1 1 0 0 1 0-2h8.491a3.013 3.013 0 0 0 2.885-2.176l1.585-5.55A1 1 0 0 0 19 5H6.74a3.007 3.007 0 0 0-2.82-2H3a1 1 0 0 0 0 2h.921a1.005 1.005 0 0 1 .962.725l.155.545v.005l1.641 5.742A3 3 0 0 0 7 18h12a1 1 0 0 0 0-2Zm-1.326-9l-1.22 4.274a1.005 1.005 0 0 1-.963.726H8.754l-.255-.892L7.326 7ZM16.5 19a1.5 1.5 0 1 0 1.5 1.5a1.5 1.5 0 0 0-1.5-1.5Z"/>
      </symbol>
      <symbol id="search" viewBox="0 0 24 24">
        <path fill="currentColor" d="M21.71 20.29L18 16.61A9 9 0 1 0 16.61 18l3.68 3.68a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.39ZM11 18a7 7 0 1 1 7-7a7 7 0 0 1-7 7Z"/>
      </symbol>
      <symbol id="arrow-left" viewBox="0 0 24 24">
        <path fill="currentColor" d="M17 11H9.41l3.3-3.29a1 1 0 1 0-1.42-1.42l-5 5a1 1 0 0 0-.21.33a1 1 0 0 0 0 .76a1 1 0 0 0 .21.33l5 5a1 1 0 0 0 1.42 0a1 1 0 0 0 0-1.42L9.41 13H17a1 1 0 0 0 0-2Z"/>
      </symbol>
      <symbol id="trash" viewBox="0 0 24 24">
        <path fill="currentColor" d="M10 18a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1ZM20 6h-4V5a3 3 0 0 0-3-3h-2a3 3 0 0 0-3 3v1H4a1 1 0 0 0 0 2h1v11a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8h1a1 1 0 0 0 0-2ZM10 5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v1h-4Zm7 14a1 1 0 0 1-1 1H8a1 1 0 0 1-1-1V8h10Zm-3-1a1 1 0 0 0 1-1v-6a1 1 0 0 0-2 0v6a1 1 0 0 0 1 1Z"/>
      </symbol>
      <symbol id="star-solid" viewBox="0 0 15 15">
        <path fill="currentColor" d="M7.953 3.788a.5.5 0 0 0-.906 0L6.08 5.85l-2.154.33a.5.5 0 0 0-.283.843l1.574 1.613l-.373 2.284a.5.5 0 0 0 .736.518l1.92-1.063l1.921 1.063a.5.5 0 0 0 .736-.519l-.373-2.283l1.574-1.613a.5.5 0 0 0-.283-.844L8.921 5.85l-.968-2.062Z"/>
      </symbol>
      <symbol id="star-outline" viewBox="0 0 15 15">
        <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" d="M7.5 9.804L5.337 11l.413-2.533L4 6.674l2.418-.37L7.5 4l1.082 2.304l2.418.37l-1.75 1.793L9.663 11L7.5 9.804Z"/>
      </symbol>
      <symbol id="instagram" viewBox="0 0 15 15">
        <path fill="none" stroke="currentColor" d="M11 3.5h1M4.5.5h6a4 4 0 0 1 4 4v6a4 4 0 0 1-4 4h-6a4 4 0 0 1-4-4v-6a4 4 0 0 1 4-4Zm3 10a3 3 0 1 1 0-6a3 3 0 0 1 0 6Z"/>
      </symbol>
      <symbol id="facebook" viewBox="0 0 15 15">
        <path fill="none" stroke="currentColor" d="M7.5 14.5a7 7 0 1 1 0-14a7 7 0 0 1 0 14Zm0 0v-8a2 2 0 0 1 2-2h.5m-5 4h5"/>
      </symbol>
      <symbol id="twitter" viewBox="0 0 15 15">
        <path fill="currentColor" d="m14.478 1.5l.5-.033a.5.5 0 0 0-.871-.301l.371.334Zm-.498 2.959a.5.5 0 1 0-1 0h1ZM.5 12.5l-.278-.416A.5.5 0 0 0 .5 13v-.5Zm.998-11l.469-.175a.5.5 0 0 0-.916-.048l.447.223Zm3.994 9l.354.353a.5.5 0 0 0-.195-.827l-.159.474ZM.5 13c2.226 0 4.016-1.25 4.846-1.853l-.708-.707C3.858 11 2.274 12 .5 12v1ZM5.346 11.147C4.617 10.416 2.566 9 .5 9v1c1.726 0 3.479 1.25 4.138 1.916l.708-.769ZM.5 9c-.226 0 .238.016.447.223l.894-.447C1.538 8.484.726 8.5.5 8.5V9Zm.968-7.325C1.574 3.127 3.614 6 7.49 6V5C4.174 5 2.421 2.54 1.966 1.325l-.937.35Zm6.49 3.325c4.307 0 7.8-3.497 7.8-7.813h-1C14.758 9.503 11.265 13 6.958 13v1ZM14.758.813C14.707.035 14.655-.5 14.5-.5v1c.051.778.003 1.25-.123 1.606l.938.35c.193-.546.232-1.178.177-2.006ZM14.5-.5c-.5 0-.75.25-1.82.809l.74.671A3.445 3.445 0 0 0 14.5.5V-.5ZM13.98.64a3.513 3.513 0 0 1-2.06 1.134l.15.989a4.514 4.514 0 0 0 2.91-1.802L13.98.64ZM.222 12.916C1.863 14.01 3.583 14 5.18 14v-1c-1.63 0-3.048-.011-4.402-.916l-.556.832Z"/>
      </symbol>
      <symbol id="youtube" viewBox="0 0 15 15">
        <path fill="currentColor" d="m1.61 12.738l-.104.489l.105-.489Zm11.78 0l.104.489l-.105-.489Zm0-10.476l.104-.489l-.105.489Zm-11.78 0l.106.489l-.105-.489ZM6.5 5.5l.277-.416A.5.5 0 0 0 6 5.5h.5Zm0 4H6a.5.5 0 0 0 .777.416L6.5 9.5Zm3-2l.277.416a.5.5 0 0 0 0-.832L9.5 7.5ZM0 3.636v7.728h1V3.636H0Zm15 7.728V3.636h-1v7.728h1ZM1.506 13.227c3.951.847 8.037.847 11.988 0l-.21-.978a27.605 27.605 0 0 1-11.568 0l-.21.978ZM13.494 1.773a28.606 28.606 0 0 0-11.988 0l.21.978a27.607 27.607 0 0 1 11.568 0l.21-.978ZM15 3.636c0-.898-.628-1.675-1.506-1.863l-.21.978c.418.09.716.458.716.885h1Zm-1 7.728a.905.905 0 0 1-.716.885l.21.978A1.905 1.905 0 0 0 15 11.364h-1Zm-14 0c0 .898.628 1.675 1.506 1.863l.21-.978A.905.905 0 0 1 1 11.364H0Zm1-7.728c0-.427.298-.796.716-.885l-.21-.978A1.905 1.905 0 0 0 0 3.636h1ZM6 5.5v4h1v-4H6Zm.777 4.416l3-2l-.554-.832l-3 2l.554.832Zm3-2.832l-3-2l-.554.832l3 2l.554-.832Z"/>
      </symbol>
      <symbol id="pinterest" viewBox="0 0 15 15">
        <path fill="none" stroke="currentColor" d="m4.5 13.5l3-7m-3.236 3a2.989 2.989 0 0 1-.764-2V7A3.5 3.5 0 0 1 7 3.5h1A3.5 3.5 0 0 1 11.5 7v.5a3 3 0 0 1-3 3a2.081 2.081 0 0 1-1.974-1.423L6.5 9m1 5.5a7 7 0 1 1 0-14a7 7 0 0 1 0 14Z"/>
      </symbol>
      <symbol id="check" viewBox="0 0 24 24">
        <path fill="currentColor" d="M18.71 7.21a1 1 0 0 0-1.42 0l-7.45 7.46l-3.13-3.14A1 1 0 1 0 5.29 13l3.84 3.84a1 1 0 0 0 1.42 0l8.16-8.16a1 1 0 0 0 0-1.47Z"/>
      </symbol>
      <symbol id="plus" viewBox="0 0 24 24">
        <path fill="currentColor" d="M19 11h-6V5a1 1 0 0 0-2 0v6H5a1 1 0 0 0 0 2h6v6a1 1 0 0 0 2 0v-6h6a1 1 0 0 0 0-2Z"/>
      </symbol>
      <symbol id="minus" viewBox="0 0 24 24">
        <path fill="currentColor" d="M19 11H5a1 1 0 0 0 0 2h14a1 1 0 0 0 0-2Z"/>
      </symbol>
      <symbol id="user" viewBox="0 0 24 24">
        <path fill="currentColor" d="M15.71 12.71a6 6 0 1 0-7.42 0a10 10 0 0 0-6.22 8.18a1 1 0 0 0 2 .22a8 8 0 0 1 15.9 0a1 1 0 0 0 1 .89h.11a1 1 0 0 0 .88-1.1a10 10 0 0 0-6.25-8.19ZM12 12a4 4 0 1 1 4-4a4 4 0 0 1-4 4Z"/>
      </symbol>
    </defs>
  </svg>

  <div class="preloader text-white fs-6 text-uppercase overflow-hidden"></div>

  <!-- Search Popup -->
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

  <!-- Cart Offcanvas -->
  <div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasCart" aria-labelledby="My Cart">
    <div class="offcanvas-header justify-content-center">
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="order-md-last">
        <h4 class="d-flex justify-content-between align-items-center mb-3">
          <span class="text-primary">Giỏ hàng của bạn</span>
          <span class="badge bg-primary rounded-pill cart-count">0</span>
        </h4>
      </div>
    </div>
  </div>

  <!-- Navbar -->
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
                  <a class="nav-link dropdown-toggle" href="shop.php" id="dropdownShop"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Cửa Hàng</a>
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
              <a href="wishlist.php" class="text-uppercase mx-3" style="color:#e74c3c;font-weight:600;">
                Yêu thích <span class="wishlist-count">(0)</span>
              </a>
            </li>
            <li class="d-none d-lg-block">
              <a href="#" class="text-uppercase mx-3" data-bs-toggle="offcanvas"
                data-bs-target="#offcanvasCart" aria-controls="offcanvasCart">Giỏ hàng <span class="cart-count">(0)</span>
              </a>
            </li>
            <li class="d-none d-lg-block">
              <a href="login.php" class="text-uppercase mx-3" id="navbar-login-btn">Đăng nhập</a>
            </li>
            <li class="d-lg-none">
              <a href="wishlist.php" class="mx-2" style="color:#e74c3c;">
                <svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#heart"></use></svg>
              </a>
            </li>
            <li class="d-lg-none">
              <a href="#" class="mx-2" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart"
                aria-controls="offcanvasCart">
                <svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#cart"></use></svg>
              </a>
            </li>
            <li class="d-lg-none">
              <a href="login.php" class="mx-2"><svg width="24" height="24" viewBox="0 0 24 24"><use xlink:href="#user"></use></svg></a>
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

  <!-- Page Hero -->
  <section class="wishlist-hero bg-light">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-2">
          <li class="breadcrumb-item"><a href="index.php">Trang Chủ</a></li>
          <li class="breadcrumb-item active" aria-current="page">Yêu Thích</li>
        </ol>
      </nav>
      <div class="d-flex align-items-center gap-3">
        <svg width="32" height="32" viewBox="0 0 24 24" style="color:#e74c3c;">
          <use xlink:href="#heart"></use>
        </svg>
        <h1 class="section-title mb-0">Sản Phẩm Yêu Thích</h1>
      </div>
    </div>
  </section>

  <!-- Main Content -->
  <section class="wishlist-section py-5">
    <div class="container">

      <!-- Summary bar (hiện khi có sản phẩm) -->
      <div class="wishlist-summary d-none" id="wishlistSummary">
        <span>Bạn đang có <strong id="wishlistCountLabel">0</strong> sản phẩm trong danh sách yêu thích</span>
        <div class="d-flex gap-2">
          <button class="btn btn-dark text-uppercase btn-move-all" id="addAllToCartBtn">
            Thêm Tất Cả Vào Giỏ
          </button>
          <button class="btn btn-outline-secondary text-uppercase btn-move-all" id="clearWishlistBtn">
            Xóa Tất Cả
          </button>
        </div>
      </div>

      <!-- Product Grid -->
      <div class="row product-grid wishlist-grid" id="wishlistGrid">
        <!-- Rendered by JS -->
      </div>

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
            <p>Sứ mệnh của chúng tôi là mang đến cho bạn những trải nghiệm mua sắm tuyệt vời nhất, với những sản phẩm chất lượng cao và dịch vụ chu đáo.</p>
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
              <li class="menu-item"><a href="wishlist.php" class="item-anchor">Yêu Thích</a></li>
              <li class="menu-item"><a href="blog.php" class="item-anchor">Blog</a></li>
              <li class="menu-item"><a href="about.php" class="item-anchor">Về Chúng Tôi</a></li>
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
            <p>Bạn có bất kỳ câu hỏi hoặc góp ý nào không? <a href="mailto:luongducthai2005@gmail.com" class="item-anchor">luongducthai2005@gmail.com</a></p>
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
  <script src="js/products.js"></script>
  <script src="js/store.js"></script>
  <script src="js/script.min.js"></script>
  <script src="js/chatbot.js"></script>

  <script>
    /* ================================================
       WISHLIST PAGE — Render & Logic
       ================================================ */

    function renderStarsHTML(rating) {
      let html = '';
      for (let i = 1; i <= 5; i++) {
        html += `<svg width="13" height="13" viewBox="0 0 15 15"><use xlink:href="${i <= rating ? '#star-solid' : '#star-outline'}"></use></svg>`;
      }
      return html;
    }

    function renderWishlistCard(product) {
      const isOnSale = product.originalPrice && product.originalPrice > product.price;
      const isNew = product.badge === 'new';
      const badgeHTML = isOnSale
        ? `<span class="badge-sale">Sale</span>`
        : isNew ? `<span class="badge-new">Mới</span>` : '';
      const priceHTML = isOnSale
        ? `<span class="old-price">$${product.originalPrice.toFixed(2)}</span> $${product.price.toFixed(2)}`
        : `$${product.price.toFixed(2)}`;

      return `
        <div class="col-sm-6 col-lg-4 col-xl-3 wishlist-card-col" data-pid="${product.id}">
          <div class="product-item image-zoom-effect">
            <div class="image-holder" style="position:relative;">
              ${badgeHTML}
              <!-- Nút xóa khỏi yêu thích -->
              <button class="btn-remove-wish" data-pid="${product.id}" title="Xóa khỏi yêu thích">
                <svg width="16" height="16" viewBox="0 0 24 24"><use xlink:href="#trash"></use></svg>
              </button>
              <a href="product.html?id=${product.id}">
                <img src="${product.images[0]}" alt="${product.name}" class="img-fluid product-image">
              </a>
              <!-- Nút thêm vào giỏ -->
              <div class="add-to-cart-overlay wish-add-cart" data-pid="${product.id}" style="cursor:pointer;">
                Thêm vào giỏ hàng
              </div>
            </div>
            <div class="product-content mt-3">
              <div class="star-rating mb-1">${renderStarsHTML(product.rating)}</div>
              <h5 class="text-uppercase fs-6 mb-1">
                <a href="product.html?id=${product.id}">${product.name}</a>
              </h5>
              <div class="d-flex align-items-center justify-content-between flex-wrap gap-1">
                <div class="price">${priceHTML}</div>
                <span class="text-secondary" style="font-size:0.75rem;">${product.categoryLabel}</span>
              </div>
            </div>
          </div>
        </div>
      `;
    }

    function renderWishlist() {
      const grid = document.getElementById('wishlistGrid');
      const summary = document.getElementById('wishlistSummary');
      const countLabel = document.getElementById('wishlistCountLabel');

      const ids = WishlistManager.getAll();
      const products = ids.map(id => getProductById(id)).filter(Boolean);

      if (products.length === 0) {
        // Trạng thái rỗng
        summary.classList.add('d-none');
        grid.innerHTML = `
          <div class="col-12">
            <div class="wishlist-empty">
              <div class="empty-icon">
                <svg width="48" height="48" viewBox="0 0 24 24" style="color:#ddd;">
                  <use xlink:href="#heart"></use>
                </svg>
              </div>
              <h4>Danh sách yêu thích đang trống</h4>
              <p>Hãy khám phá cửa hàng và nhấn biểu tượng ❤ để thêm sản phẩm yêu thích của bạn vào đây.</p>
              <a href="shop.php" class="btn btn-dark text-uppercase px-5">Khám Phá Sản Phẩm</a>
            </div>
          </div>
        `;
        return;
      }

      // Hiện summary bar
      summary.classList.remove('d-none');
      countLabel.textContent = products.length;

      // Render cards
      grid.innerHTML = products.map(renderWishlistCard).join('');

      // Gắn event: xóa khỏi yêu thích
      grid.querySelectorAll('.btn-remove-wish').forEach(btn => {
        btn.addEventListener('click', function (e) {
          e.preventDefault();
          const pid = parseInt(this.dataset.pid);
          WishlistManager.toggle(pid); // toggle = remove nếu đã có
          // Animate card ra khỏi grid
          const col = this.closest('.wishlist-card-col');
          if (col) {
            col.style.transition = 'opacity 0.3s, transform 0.3s';
            col.style.opacity = '0';
            col.style.transform = 'scale(0.92)';
            setTimeout(() => {
              col.remove();
              // Cập nhật lại count label
              const remaining = WishlistManager.getAll().length;
              if (remaining === 0) {
                renderWishlist(); // hiện empty state
              } else {
                countLabel.textContent = remaining;
              }
            }, 300);
          }
        });
      });

      // Gắn event: thêm vào giỏ hàng (overlay)
      grid.querySelectorAll('.wish-add-cart').forEach(overlay => {
        overlay.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopPropagation();
          const pid = parseInt(this.dataset.pid);
          CartManager.add(pid, 1);
        });
      });
    }

    // Nút "Thêm tất cả vào giỏ"
    document.getElementById('addAllToCartBtn').addEventListener('click', function () {
      const ids = WishlistManager.getAll();
      if (ids.length === 0) return;
      ids.forEach(id => CartManager.add(id, 1));
    });

    // Nút "Xóa tất cả"
    document.getElementById('clearWishlistBtn').addEventListener('click', function () {
      if (!confirm('Bạn có chắc muốn xóa toàn bộ danh sách yêu thích không?')) return;
      const ids = [...WishlistManager.getAll()];
      ids.forEach(id => {
        const list = WishlistManager.getAll();
        const idx = list.indexOf(id);
        if (idx >= 0) {
          list.splice(idx, 1);
          localStorage.setItem('lvt_wishlist', JSON.stringify(list));
        }
      });
      UIManager.updateCounts();
      renderWishlist();
    });

    // Khởi tạo khi trang load
    document.addEventListener('DOMContentLoaded', function () {
      renderWishlist();
    });
  </script>
</body>

</html>

