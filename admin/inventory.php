<?php
session_start();
include '../includes/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
}

$result = mysqli_query($conn, "SELECT * FROM inventory");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="d-flex justify-content-between mb-3">

<h2>📦 INVENTORY</h2>

<a href="add_inventory.php" class="btn btn-primary">
Add Item
</a>

</div>

<div class="card shadow">

<div class="card-body">

<table class="table table-bordered">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Ingredient</th>
<th>Stock</th>
<th>Min Level</th>
<th>Unit</th>
<th>Status</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)){ 

$status = ($row['stock_quantity'] <= $row['minimum_level']) 
? "LOW STOCK" : "OK";
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['ingredient_name']; ?></td>
<td><?php echo $row['stock_quantity']; ?></td>
<td><?php echo $row['minimum_level']; ?></td>
<td><?php echo $row['unit']; ?></td>

<td>
<span class="badge bg-<?php echo ($status=="LOW STOCK") ? "danger" : "success"; ?>">
<?php echo $status; ?>
</span>
</td>

<td>

<a href="edit_inventory.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
Edit
</a>

<a href="delete_inventory.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">
Delete
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>
Compose
