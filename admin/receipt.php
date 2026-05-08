<?php
include '../includes/config.php';

$id = $_GET['id'];

$order = mysqli_query($conn,"
SELECT * FROM orders WHERE id=$id
");

$data = mysqli_fetch_assoc($order);

$items = mysqli_query($conn,"
SELECT order_items.*, products.product_name
FROM order_items
LEFT JOIN products ON order_items.product_id = products.id
WHERE order_id=$id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-body">

<h2>☕ GOOD DAYS CAFÉ</h2>
<p>Official Receipt</p>

<hr>

<h5>Order ID: <?php echo $id; ?></h5>

<table class="table table-bordered">

<tr>
<th>Item</th>
<th>Qty</th>
<th>Price</th>
<th>Total</th>
</tr>

<?php while($row = mysqli_fetch_assoc($items)){ ?>

<tr>
<td><?php echo $row['product_name']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td>₱<?php echo $row['price']; ?></td>
<td>₱<?php echo $row['subtotal']; ?></td>
</tr>

<?php } ?>

</table>

<h4>Total: ₱<?php echo $data['total_amount']; ?></h4>
<h4>Cash: ₱<?php echo $data['cash_amount']; ?></h4>
<h4>Change: ₱<?php echo $data['change_amount']; ?></h4>

<button onclick="window.print()" class="btn btn-dark">
Print Receipt
</button>

</div>

</div>

</div>

</body>
</html>