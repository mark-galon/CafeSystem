<?php
include '../includes/config.php';

if(isset($_POST['save'])){

    $name = $_POST['ingredient_name'];
    $stock = $_POST['stock_quantity'];
    $min = $_POST['minimum_level'];
    $unit = $_POST['unit'];

    mysqli_query($conn,"
    INSERT INTO inventory(ingredient_name, stock_quantity, minimum_level, unit)
    VALUES('$name','$stock','$min','$unit')
    ");

    header("Location: inventory.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-body">

<h3>Add Ingredient</h3>

<form method="POST">

<input type="text" name="ingredient_name" class="form-control mb-2" placeholder="Ingredient Name" required>

<input type="number" name="stock_quantity" class="form-control mb-2" placeholder="Stock Quantity" required>

<input type="number" name="minimum_level" class="form-control mb-2" placeholder="Minimum Level" required>

<input type="text" name="unit" class="form-control mb-2" placeholder="Unit (kg, pcs, etc)" required>

<button name="save" class="btn btn-success w-100">
Save
</button>

</form>

</div>

</div>

</div>

</body>
</html>
Compose
