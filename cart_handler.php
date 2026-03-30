<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');


if (isset($_GET['action']) && $_GET['action'] === 'count') {
    $cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
    echo json_encode(['cart_count' => $cart_count]);
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (isset($data['id'], $data['name'], $data['price'])) {
        $id = $data['id'];
        $name = $data['name'];
        $price = $data['price'];
        
        $_SESSION['cart'][$id] = [
            'name' => $name,
            'price' => $price
        ];
        
        $cart_count = count($_SESSION['cart']);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Added to cart!',
            'cart_count' => $cart_count
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>