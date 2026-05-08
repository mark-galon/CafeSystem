<?php
session_start();
include '../includes/config.php';

if(empty($_SESSION['cart'])){
    header("Location: pos.php");
    exit;
}

// calculate total
$total = 0;

foreach($_SESSION['cart'] as $item){
    $total += $item['price'] * $item['qty'];
}

// insert order
mysqli_query($conn,"
INSERT INTO orders(total_amount)
VALUES($total)
");

$order_id = mysqli_insert_id($conn);

// insert items
foreach($_SESSION['cart'] as $item){

mysqli_query($conn,"
INSERT INTO order_items(order_id, product_id, quantity, price, subtotal)
VALUES(
$order_id,
{$item['id']},
{$item['qty']},
{$item['price']},
{$item['price']} * {$item['qty']}
)
");

}

unset($_SESSION['cart']);

echo "<script>
alert('Order Successful!');
window.location.href='pos.php';
</script>";
?>
Compose
