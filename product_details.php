<?php
include 'config.php';
include 'header.php';

$id = $_GET['id'] ?? 1;
$sql = "SELECT * FROM products WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    echo "<h2 style='text-align:center;'>Product not found</h2>";
    echo "<a href='menu.php' class='btn' style='display:inline-block; margin-top:20px;'>Back to Menu</a>";
    include 'footer.php';
    exit;
}
?>

<div class="container" style="max-width: 800px;">
    <a href="menu.php" style="text-decoration: none; color: var(--deep-pink);">← Back to Menu</a>
    <div style="display: flex; gap: 30px; margin-top: 30px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 300px;">
            <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" style="width: 100%; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        </div>
        <div style="flex: 1; min-width: 300px;">
            <h1 style="color: var(--deep-pink);"><?php echo $product['name']; ?></h1>
            <h2 style="color: var(--caramel);">$<?php echo $product['price']; ?></h2>
            <p style="font-size: 1.1rem; line-height: 1.6;"><?php echo $product['details']; ?></p>
            <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
            <p><strong>Category:</strong> <?php echo ucfirst($product['category']); ?></p>
            <p><strong>Description:</strong> <?php echo $product['description']; ?></p>
            <button class="btn" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo $product['name']; ?>', <?php echo $product['price']; ?>)">Add to Cart</button>
        </div>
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