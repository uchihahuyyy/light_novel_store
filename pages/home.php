<?php include __DIR__ . '/../includes/db.php'; ?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<link rel="stylesheet" href="<?php echo $base_url; ?>/css/global.css">
<link rel="stylesheet" href="<?php echo $base_url; ?>/css/home.css">

<main class="home-container">
    <section class="product-section">
        <h2 class="section-title">Sản phẩm nổi bật</h2>
        <div class="product-grid">
            <?php
            $sql = "SELECT * FROM products LIMIT 8";
            $result = $conn->query($sql);

            while ($row = $result->fetch_assoc()) {
                echo '<div class="product-card">';
                echo '<div class="product-image">';
                echo '<img src="' . $base_url . '/img/' . $row['image'] . '" alt="' . $row['title'] . '" loading="lazy">';
                echo '</div>';
                echo '<div class="product-info">';
                echo '<h3 class="product-title">' . $row['title'] . ' - Tập ' . $row['volume'] . '</h3>';
                echo '<p class="product-price">' . number_format($row['price']) . '₫</p>';
                echo '<div class="product-buttons">';
                echo '<button class="btn add-to-cart" data-id="' . $row['id'] . '">Thêm vào giỏ</button>';
                echo '<a href="' . $base_url . '/pages/detail.php?id=' . $row['id'] . '" class="btn view-detail">Chi tiết</a>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>
    </section>

    <div id="home-cart-message" class="cart-message"></div>
</main>

<script>
document.querySelectorAll('.add-to-cart').forEach(button => {
    button.addEventListener('click', function () {
        const productId = this.getAttribute('data-id');
        const messageElement = document.getElementById('home-cart-message');

        fetch('<?php echo $base_url; ?>/functions/add_to_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'id=' + productId
        })
        .then(response => response.text())
        .then(data => {
            messageElement.textContent = data;
            messageElement.style.opacity = 1;
            
            setTimeout(() => {
                messageElement.style.opacity = 0;
            }, 3000);
        });
    });
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>