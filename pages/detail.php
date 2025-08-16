<?php
include '../includes/db.php';
include '../includes/header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>Không tìm thấy sản phẩm!</p>";
    include '../includes/footer.php';
    exit;
}

$id = intval($_GET['id']);

$sql = "SELECT p.*, c.name as category_name FROM products p 
        JOIN categories c ON p.category_id = c.id 
        WHERE p.id = $id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<p>Sản phẩm không tồn tại.</p>";
    include '../includes/footer.php';
    exit;
}

$product = $result->fetch_assoc();
?>

<div class="product-detail" style="padding: 40px; max-width: 900px; margin: auto;">
    <div style="display: flex; gap: 30px; align-items: flex-start; flex-wrap: wrap;">
        <img src="<?php echo $base_url . '/img/' . $product['image']; ?>" alt="<?php echo $product['title']; ?>" style="max-width: 300px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
        <div style="flex: 1;">
            <h2><?php echo $product['title'] . ' - Tập ' . $product['volume']; ?></h2>
            <p><strong>Tác giả:</strong> <?php echo $product['author']; ?></p>
            <p><strong>Thể loại:</strong> <?php echo $product['category_name']; ?></p>
            <p><strong>Giá:</strong> <?php echo number_format($product['price']); ?> VND</p>
            <p><strong>Mô tả:</strong><br><?php echo nl2br($product['description']); ?></p>

            <button class="add-to-cart-btn" data-id="<?php echo $product['id']; ?>" 
               style="margin-top: 20px; padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
               Thêm vào giỏ hàng
            </button>
            <p id="cart-message" style="color: green; font-weight: bold; margin-top: 10px;"></p>
        </div>
    </div>
</div>

<script>
document.querySelector('.add-to-cart-btn').addEventListener('click', function() {
    const productId = this.getAttribute('data-id');

    fetch('<?php echo $base_url; ?>/functions/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'id=' + productId
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('cart-message').textContent = data;
    });
});
</script>

<?php include '../includes/footer.php'; ?>
