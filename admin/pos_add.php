<?php
session_start();
include '../includes/config.php';

$id = $_POST['id'];
$qty = $_POST['qty'];

$product = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
$row = mysqli_fetch_assoc($product);

$item = [
    "id" => $row['id'],
    "name" => $row['product_name'],
    "price" => $row['price'],
    "qty" => $qty
];

// Add to cart
$_SESSION['cart'][] = $item;

header("Location: pos.php");
?>