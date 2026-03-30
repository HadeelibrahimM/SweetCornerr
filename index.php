<?php
include 'config.php';
include 'header.php';

$sql = "SELECT * FROM products LIMIT 3";
$result = $conn->query($sql);
?>

<section class="hero">
    <h1>Welcome to Sweet Corner</h1>
    <p>Where every bite is a celebration! 🎉</p>
    <a href="menu.php" class="btn">View Full Menu</a>
</section>

<div class="container">
    <h2 style="text-align: center; color: var(--deep-pink); margin-bottom: 30px;">Our Best Sellers</h2>
    <div class="product-grid">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                    <h3><?php echo $row['name']; ?></h3>
                    <p><?php echo $row['description']; ?></p>
                    <div class="price">$<?php echo $row['price']; ?></div>
                    <a href="menu.php" class="btn">Order Now</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No products available yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>