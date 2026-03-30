<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'];
    }
    
    $sql = "INSERT INTO orders (customer_name, address, phone, total, status) VALUES (?, ?, ?, ?, 'pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssd", $name, $address, $phone, $total);
    $stmt->execute();
    
    unset($_SESSION['cart']);
}
?>

<div class="container" style="text-align: center; padding: 100px 20px;">
    <h1 style="color: var(--deep-pink); font-size: 3rem;">Thank You! 🎉</h1>
    <p style="font-size: 1.5rem; color: var(--caramel);">Your order has been placed successfully!</p>
    <p style="font-size: 1.2rem;">We will contact you soon to confirm your order.</p>
    <div style="margin-top: 30px;">
        <a href="index.php" class="btn">Back to Home</a>
        <a href="menu.php" class="btn" style="background: var(--caramel);">Order More</a>
    </div>
</div>

<?php include 'footer.php'; ?>