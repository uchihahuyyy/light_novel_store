<?php
session_start();
include '../includes/db.php';
include('../includes/header.php'); 
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - Light Novel Store</title>
    <link rel="stylesheet" href="/light_novel_store/css/global.css">
    <link rel="stylesheet" href="/light_novel_store/css/cart.css">
</head>
<body>
    <?php
    // Xử lý thêm sản phẩm vào giỏ
    if (isset($_GET['action']) && $_GET['action'] === 'add' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = 1;
        } else {
            $_SESSION['cart'][$id]++;
        }
        header("Location: cart.php");
        exit;
    }

    // Xử lý xóa sản phẩm
    if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        unset($_SESSION['cart'][$id]);
        header("Location: cart.php");
        exit;
    }
    ?>

    <main class="main-content">
        <div class="cart-page-container <?php echo empty($_SESSION['cart']) ? 'empty-cart' : ''; ?>">
            <h2 class="cart-title">🛒 Giỏ hàng của bạn</h2>

            <?php if (empty($_SESSION['cart'])): ?>
                <div class="empty-cart-wrapper">
                    <p class="empty-cart-message">Giỏ hàng trống.</p>
                    <a href="/light_novel_store" class="continue-shopping-btn">Tiếp tục mua sắm</a>
                </div>
            <?php else: ?>
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Ảnh</th>
                            <th>Tên sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Tổng</th>
                            <th>Xóa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total = 0;
                        foreach ($_SESSION['cart'] as $product_id => $qty):
                            $sql = "SELECT * FROM products WHERE id = $product_id";
                            $result = $conn->query($sql);
                            if ($result && $result->num_rows > 0):
                                $product = $result->fetch_assoc();
                                $subtotal = $product['price'] * $qty;
                                $total += $subtotal;
                        ?>
                            <tr class="cart-item">
                                <td class="product-image"><img src="<?php echo $base_url . '/img/' . $product['image']; ?>" alt="<?php echo $product['title']; ?>"></td>
                                <td class="product-title"><?php echo $product['title'] . ' - Tập ' . $product['volume']; ?></td>
                                <td class="product-price"><?php echo number_format($product['price']); ?>₫</td>
                                <td class="product-quantity"><?php echo $qty; ?></td>
                                <td class="product-subtotal"><?php echo number_format($subtotal); ?>₫</td>
                                <td class="product-remove">
                                    <a href="cart.php?action=remove&id=<?php echo $product['id']; ?>" class="remove-btn">X</a>
                                </td>
                            </tr>
                        <?php
                            endif;
                        endforeach;
                        ?>
                    </tbody>
                </table>

                <div class="cart-summary">
                    <p class="cart-total"><strong>Tổng cộng:</strong> <?php echo number_format($total); ?>₫</p>
                    <a href="checkout.php" class="checkout-btn">Tiến hành thanh toán</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>
</body>
</html>