<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';
include 'header.php';

if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
}

$cart_items = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart_items as $item) {
    $total += $item['price'];
}
?>

<div class="container">
    <h1 style="text-align: center; color: var(--deep-pink);">Your Sweet Cart 🛒</h1>
    
    <?php if (empty($cart_items)): ?>
        <p style="text-align: center; font-size: 1.2rem;">Your cart is empty! Go add some sweets. 🧁</p>
        <div style="text-align: center; margin-top: 20px;">
            <a href="menu.php" class="btn">Go to Menu</a>
        </div>
    <?php else: ?>
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 15px; overflow: hidden;">
            <tr style="background: var(--primary-pink);">
                <th style="padding: 15px; text-align: left;">Product</th>
                <th style="padding: 15px; text-align: center;">Price</th>
                <th style="padding: 15px; text-align: center;">Action</th>
            </tr>
            <?php foreach ($cart_items as $id => $item): ?>
                <tr>
                    <td style="padding: 15px;"><?php echo $item['name']; ?></td>
                    <td style="padding: 15px; text-align: center;">$<?php echo $item['price']; ?></td>
                    <td style="padding: 15px; text-align: center;">
                        <a href="cart.php?remove=<?php echo $id; ?>" style="color: red; text-decoration: none; font-weight: bold;">Remove</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="2" style="text-align: right; padding: 15px; font-weight: bold; font-size: 1.2rem;">Total:</td>
                <td style="padding: 15px; text-align: center; font-weight: bold; font-size: 1.2rem;">$<?php echo $total; ?></td>
            </tr>
        </table>
        <div style="text-align: center; margin-top: 30px;">
            <a href="menu.php" class="btn">Continue Shopping</a>
            <a href="checkout.php" class="btn" style="background: var(--caramel);">Checkout</a>
        </div>
    <?php endif; ?>
</div>

<script>

document.addEventListener('DOMContentLoaded', function() {
    fetch('cart_handler.php?action=count')
        .then(response => response.json())
        .then(data => {
            if(data.cart_count) {
                document.getElementById('cart-count').innerText = data.cart_count;
            }
        });
});
</script>

<?php include 'footer.php'; ?>