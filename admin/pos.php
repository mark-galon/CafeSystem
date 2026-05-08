<?php
session_start();
include '../includes/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
}

// Get products
$products = mysqli_query($conn, "
SELECT products.*, categories.category_name
FROM products
LEFT JOIN categories ON products.category_id = categories.id
WHERE availability='Available'
");

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>POS System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container-fluid mt-3">

<div class="row">

<!-- LEFT SIDE (MENU) -->
<div class="col-md-8">

<h3>☕ MENU</h3>

<div class="row">

<?php while($row = mysqli_fetch_assoc($products)){ ?>

<div class="col-md-4 mb-3">

<div class="card shadow">

<img src="../assets/images/<?php echo $row['image']; ?>"
height="150">

<div class="card-body">

<h5><?php echo $row['product_name']; ?></h5>

<p>
Category: <?php echo $row['category_name']; ?><br>
Price: ₱<?php echo $row['price']; ?>
</p>

<form method="POST" action="pos_add.php">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<input type="number" name="qty" value="1" class="form-control mb-2">

<button class="btn btn-primary w-100" name="add">
Add to Order
</button>

</form>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<!-- RIGHT SIDE (CART) -->
<div class="col-md-4">

<h3>🧾 ORDER SUMMARY</h3>

<div class="card shadow">

<div class="card-body">

<?php 
$total = 0;

if(!empty($_SESSION['cart'])){
foreach($_SESSION['cart'] as $key => $item){
$total += $item['price'] * $item['qty'];
?>

<div class="border-bottom mb-2">

<strong><?php echo $item['name']; ?></strong><br>

Qty: <?php echo $item['qty']; ?> <br>

Price: ₱<?php echo $item['price']; ?>

</div>

<?php }} ?>

<h4>Total: ₱<?php echo $total; ?></h4>

<a href="checkout.php" class="btn btn-success w-100 mt-2">
Checkout
</a>

<a href="pos_clear.php" class="btn btn-danger w-100 mt-2">
Clear Cart
</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>