<?php
session_start();
include '../includes/db.php';
include '../includes/header.php';?>
<link rel="stylesheet" href="/light_novel_store/css/global.css">
<link rel="stylesheet" href="/light_novel_store/css/checkout.css">
<?php


// Nếu chưa đăng nhập, chuyển hướng về trang đăng nhập
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Nếu giỏ hàng rỗng
if (empty($_SESSION['cart'])) {
    echo "<div style='padding: 40px;'><h3>🛒 Giỏ hàng trống. <a href='$base_url/index.php'>Quay lại mua hàng</a></h3></div>";
    include '../includes/footer.php';
    exit;
}

// Xử lý đặt hàng khi submit form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $address = trim($_POST['address']);
    $note    = trim($_POST['note']);

    // TODO: Có thể lưu đơn hàng vào CSDL tại đây

    // Xóa giỏ hàng
    $_SESSION['cart'] = [];

    echo "<div style='padding: 40px;'><h3>✅ Đặt hàng thành công! Cảm ơn bạn, <strong>$name</strong>.</h3>";
    echo "<p>📦 Sách sẽ được gửi tới địa chỉ: <strong>$address</strong></p>";
    echo "<a href='$base_url/index.php'>🛍️ Tiếp tục mua hàng</a></div>";
    include '../includes/footer.php';
    exit;
}
?>

<div class="checkout-container">
    <h2>🧾 Xác nhận đơn hàng</h2>

    <table class="checkout-table">
        <thead>
            <tr>
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Tổng</th>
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
                <tr>
                    <td><?= htmlspecialchars($product['title'] . ' - Tập ' . $product['volume']) ?></td>
                    <td><?= number_format($product['price']) ?> VND</td>
                    <td><?= $qty ?></td>
                    <td><?= number_format($subtotal) ?> VND</td>
                </tr>
            <?php
                endif;
            endforeach;
            ?>
        </tbody>
    </table>

    <h3>Tổng cộng: <span style="color: #d9534f;"><?= number_format($total) ?> VND</span></h3>

    <form method="POST" class="checkout-form">
        <label>👤 Họ tên người nhận:</label>
        <input type="text" name="name" required>

        <label>📧 Email:</label>
        <input type="email" name="email" required>

        <label>🏠 Địa chỉ giao hàng:</label>
        <textarea name="address" rows="3" required></textarea>

        <label>📝 Ghi chú:</label>
        <textarea name="note" rows="3"></textarea>

        <button type="submit">✅ Xác nhận đặt hàng</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
