<?php
include 'config.php';
include 'header.php';

$category = isset($_GET['cat']) ? $_GET['cat'] : '';
if ($category) {
    $sql = "SELECT * FROM products WHERE category = ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM products ORDER BY id DESC";
    $result = $conn->query($sql);
}


?>


<div class="container">
    <h1 style="text-align: center; color: var(--deep-pink); margin-bottom: 40px;">Our Sweet Menu</h1>
    
    <div style="text-align: center; margin-bottom: 30px;">
        <a href="menu.php" class="btn" style="background: var(--deep-pink);">All</a>
        <a href="menu.php?cat=latte" class="btn" style="background: #fff; color: var(--caramel); border: 1px solid var(--deep-pink);">Lattes</a>
        <a href="menu.php?cat=cupcake" class="btn" style="background: #fff; color: var(--caramel); border: 1px solid var(--deep-pink);">Cupcakes</a>
        <a href="menu.php?cat=dessert" class="btn" style="background: #fff; color: var(--caramel); border: 1px solid var(--deep-pink);">Desserts</a>
    </div>

    <div class="product-grid">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <a href="product_details.php?id=<?php echo $row['id']; ?>">
                        <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                    </a>
                    <h3><?php echo $row['name']; ?></h3>
                    <p style="font-size: 0.9rem; color: #666;"><?php echo $row['description']; ?></p>
                    <div class="price">$<?php echo $row['price']; ?></div>
                    <button class="btn" onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo $row['name']; ?>', <?php echo $row['price']; ?>)">Add to Cart</button>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align: center; font-size: 1.2rem;">No products found in this category! 🍰</p>
        <?php endif; ?>
    </div>
</div>

<script>
function addToCart(id, name, price) {
    fetch('cart_handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id: id, name: name, price: price})
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            alert(name + " added to cart! 🧁");
            location.reload();
        }
    });
}
</script>

<?php include 'footer.php'; ?>