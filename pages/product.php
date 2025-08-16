<?php
session_start();
include '../includes/db.php';
include '../includes/header.php';

// Xử lý phân trang
$items_per_page = 20;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($current_page < 1) $current_page = 1;

// Xử lý tìm kiếm
$search_condition = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_term = $conn->real_escape_string($_GET['search']);
    $search_condition = "WHERE title LIKE '%$search_term%' OR author LIKE '%$search_term%'";
}

// Lấy tổng số sản phẩm
$total_items_query = "SELECT COUNT(DISTINCT CONCAT(title, '|', volume)) FROM products $search_condition";
$total_items = $conn->query($total_items_query)->fetch_row()[0];
$total_pages = ceil($total_items / $items_per_page);

if ($current_page > $total_pages && $total_pages > 0) {
    $current_page = $total_pages;
}

// Mặc định sắp xếp theo A-Z
$order_by = 'title ASC';
$offset = ($current_page - 1) * $items_per_page;

// Lấy sản phẩm theo trang
$sql = "SELECT p.* 
        FROM products p
        JOIN (
            SELECT MIN(id) as min_id 
            FROM products 
            $search_condition
            GROUP BY title, volume
        ) as unique_products ON p.id = unique_products.min_id
        $search_condition
        ORDER BY $order_by 
        LIMIT $items_per_page OFFSET $offset";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sản phẩm</title>
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/global.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/product.css?v=<?php echo time(); ?>">
</head>
<body>
    <main class="product-page-main">
        <section class="product-listing-section">
            <h2 class="product-listing-title">Danh sách sản phẩm</h2>
            
            <div class="product-search-wrapper">
                <form method="GET" action="" class="product-search-form">
                    <input type="text" name="search" placeholder="Tìm kiếm sản phẩm..." 
                           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" 
                           class="product-search-input">
                    <button type="submit" class="product-search-button">Tìm kiếm</button>
                </form>
            </div>
            
            <?php if ($result->num_rows > 0): ?>
                <div class="product-items-grid">
                    <?php while ($product = $result->fetch_assoc()): ?>
                        <article class="product-item-card">
                            <div class="product-item-image-container">
                                <img src="<?php echo $base_url . '/img/' . $product['image']; ?>" 
                                     alt="<?php echo htmlspecialchars($product['title']); ?>" 
                                     loading="lazy" class="product-item-image">
                            </div>
                            <div class="product-item-info">
                                <h3 class="product-item-title"><?php echo htmlspecialchars($product['title'] . ' - Tập ' . $product['volume']); ?></h3>
                                <p class="product-item-price"><?php echo number_format($product['price']); ?>₫</p>
                                <div class="product-item-actions">
                                    <button class="product-action-button product-add-to-cart add-to-cart" data-id="<?php echo $product['id']; ?>">Thêm vào giỏ</button>
                                    <a href="<?php echo $base_url . '/pages/detail.php?id=' . $product['id']; ?>" class="product-action-button product-view-detail">Chi tiết</a>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="product-empty-message">
                    Không tìm thấy sản phẩm nào.
                </div>
            <?php endif; ?>
            
            <?php if ($total_pages > 1): ?>
                <nav class="product-pagination-nav">
                    <div class="product-pagination-container">
                        <?php if ($current_page > 1): ?>
                            <a href="?page=1<?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>" class="product-pagination-link product-pagination-first" title="Trang đầu">«</a>
                            <a href="?page=<?php echo $current_page - 1; ?><?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>" class="product-pagination-link product-pagination-prev" title="Trang trước">‹</a>
                        <?php endif; ?>
                        
                        <div class="product-pagination-numbers">
                            <?php 
                            $start_page = max(1, $current_page - 2);
                            $end_page = min($total_pages, $start_page + 4);
                            
                            if ($end_page - $start_page < 4) {
                                $start_page = max(1, $end_page - 4);
                            }
                            
                            if ($start_page > 1): ?>
                                <a href="?page=1<?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>" class="product-pagination-link">1</a>
                                <?php if ($start_page > 2): ?>
                                    <span class="product-pagination-dots">...</span>
                                <?php endif; ?>
                            <?php endif;
                            
                            for ($i = $start_page; $i <= $end_page; $i++): ?>
                                <a href="?page=<?php echo $i; ?><?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>" 
                                   class="product-pagination-link <?php echo $i == $current_page ? 'product-pagination-active' : ''; ?>">
                                    <?php echo $i; ?>
                                </a>
                            <?php endfor; 
                            
                            if ($end_page < $total_pages): ?>
                                <?php if ($end_page < $total_pages - 1): ?>
                                    <span class="product-pagination-dots">...</span>
                                <?php endif; ?>
                                <a href="?page=<?php echo $total_pages; ?><?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>" class="product-pagination-link"><?php echo $total_pages; ?></a>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($current_page < $total_pages): ?>
                            <a href="?page=<?php echo $current_page + 1; ?><?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>" class="product-pagination-link product-pagination-next" title="Trang sau">›</a>
                            <a href="?page=<?php echo $total_pages; ?><?php echo isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : ''; ?>" class="product-pagination-link product-pagination-last" title="Trang cuối">»</a>
                        <?php endif; ?>
                    </div>
                </nav>
            <?php endif; ?>

            <div id="product-cart-message" class="product-cart-message"></div>
        </section>
    </main>

    <script>
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            const messageElement = document.getElementById('product-cart-message');


            fetch('<?php echo $base_url; ?>/functions/add_to_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'id=' + productId
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    messageElement.textContent = data.message;
                    messageElement.style.opacity = 1;
                    
                    setTimeout(() => {
                        messageElement.style.opacity = 0;
                    }, 3000);
                    
                    updateCartCount(data.cart_count);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    });

    function updateCartCount(count) {
        const cartCount = document.querySelector('.cart-count');
        if (cartCount) {
            cartCount.textContent = count;
            cartCount.classList.add('pulse');
            setTimeout(() => cartCount.classList.remove('pulse'), 500);
        }
    }
    </script>

    <?php include '../includes/footer.php'; ?>
</body>
</html>