<?php
session_start();
include '../includes/config.php';

if(empty($_SESSION['cart'])){
    header("Location: pos.php");
    exit;
}

$total = 0;

foreach($_SESSION['cart'] as $item){
    $total += $item['price'] * $item['qty'];
}

if(isset($_POST['pay'])){

    $cash = $_POST['cash'];

    if($cash < $total){
        echo "<script>alert('Insufficient Cash!');</script>";
    } else {

        $change = $cash - $total;

        // Save order
        mysqli_query($conn,"
        INSERT INTO orders(total_amount, cash_amount, change_amount, order_status)
        VALUES($total, $cash, $change, 'Completed')
        ");

        $order_id = mysqli_insert_id($conn);

        // Save items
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
        alert('Payment Successful!');
        window.location.href='receipt.php?id=$order_id';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-body">

<h3>💳 PAYMENT</h3>

<h4>Total Amount: ₱<?php echo $total; ?></h4>

<form method="POST">

<div class="mb-3">
<label>Cash Input</label>
<input type="number" name="cash" class="form-control" required>
</div>

<button class="btn btn-success w-100" name="pay">
Confirm Payment
</button>

</form>

</div>

</div>

</div>

</body>
</html>