<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Light Novel Store</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/global.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/header.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<header class="main-header">
    <div class="header-container">
        <div class="logo-container">
            <a href="<?= $base_url ?>/pages/home.php" class="logo">
                <i class="fas fa-book-open"></i>
                <span>Xuân Huy Light Novel</span>
            </a>
        </div>
        
        <nav class="main-nav">
            <ul class="nav-menu">
                <li><a href="<?= $base_url ?>/pages/home.php"><i class="fas fa-home"></i> Trang chủ</a></li>
                <li><a href="<?= $base_url ?>/pages/product.php"><i class="fas fa-list"></i> Sản phẩm</a></li>
                <li><a href="<?= $base_url ?>/pages/cart.php" class="cart-link">
                    <i class="fas fa-shopping-cart"></i> Giỏ hàng
                    <?php if (!empty($_SESSION['cart'])): ?>
                        <span class="cart-count"><?= array_sum($_SESSION['cart']) ?></span>
                    <?php endif; ?>
                </a></li>

                <?php if (isset($_SESSION['username'])): ?>
                    <li><a href="<?= $base_url ?>/pages/checkout.php"><i class="fas fa-credit-card"></i> Thanh toán</a></li>
                    <li><a href="<?= $base_url ?>/pages/logout.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a></li>
                <?php else: ?>
                    <li><a href="<?= $base_url ?>/pages/login.php"><i class="fas fa-sign-in-alt"></i> Đăng nhập</a></li>
                    <li><a href="<?= $base_url ?>/pages/register.php"><i class="fas fa-user-plus"></i> Đăng ký</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="search-container">
            <form class="search-form" action="<?= $base_url ?>/pages/product.php" method="GET">
                <input type="text" name="search" placeholder="Tìm kiếm sản phẩm..." class="search-input">
                <button type="submit" class="search-button"><i class="fas fa-search"></i></button>
            </form>
        </div>
        
        <button class="mobile-menu-button">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</header>