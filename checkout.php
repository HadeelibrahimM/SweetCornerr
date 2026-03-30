<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';
include 'header.php';

if (empty($_SESSION['cart'])) {
    echo "<h2 style='text-align:center;'>Your cart is empty!</h2>";
    echo "<a href='menu.php' class='btn' style='display:inline-block; margin-top:20px;'>Go to Menu</a>";
    include 'footer.php';
    exit;
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'];
}
?>

<div class="container" style="max-width: 600px;">
    <h1 style="text-align: center; color: var(--deep-pink);">Checkout 🛒</h1>
    <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        <h3>Order Summary</h3>
        <ul style="list-style: none; padding: 0;">
            <?php foreach ($_SESSION['cart'] as $item): ?>
                <li style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <span><?php echo $item['name']; ?></span>
                    <span>$<?php echo $item['price']; ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <h3 style="text-align: right;">Total: $<?php echo $total; ?></h3>
        
        <form action="process_order.php" method="POST" style="margin-top: 20px;">
            <input type="text" name="name" placeholder="Name" required style="width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px;">
            <input type="text" name="address" placeholder="Address" required style="width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px;">
            <input type="text" name="phone" placeholder="Phone Number" required style="width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px;">
            <button type="submit" class="btn" style="width: 100%;">Place Order</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>