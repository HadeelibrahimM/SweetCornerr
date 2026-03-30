<?php
session_start();

$id = $_POST['id'];

if(isset($_POST['increase'])) {
    $_SESSION['cart'][$id]['quantity']++;
}

if(isset($_POST['decrease'])) {
    if($_SESSION['cart'][$id]['quantity'] > 1) {
        $_SESSION['cart'][$id]['quantity']--;
    }
}

header("Location: cart.php");
exit();
?>