<?php
session_start();
include '../includes/config.php';

// CHECK DATABASE CONNECTION
if (!$conn) {
    die("Database connection failed.");
}

// CHECK IF PRODUCTS TABLE EXISTS
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'products'");

if(mysqli_num_rows($check_table) == 0){
    die("ERROR: products table does not exist. Please create it in phpMyAdmin.");
}

// FETCH PRODUCTS
$query = "SELECT * FROM products";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Products</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">

        <h2>Products</h2>

        <a href="add_product.php" class="btn btn-primary">
            Add Product
        </a>

    </div>

    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Category ID</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Image</th>
                        <th>Availability</th>
                    </tr>

                </thead>

                <tbody>

                <?php
                if(mysqli_num_rows($result) > 0){

                    while($row = mysqli_fetch_assoc($result)){
                ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo $row['product_name']; ?></td>

                        <td><?php echo $row['category_id']; ?></td>

                        <td>₱<?php echo $row['price']; ?></td>

                        <td><?php echo $row['stock']; ?></td>

                        <td>
                            <img src="../assets/images/<?php echo $row['image']; ?>"
                                 width="80">
                        </td>

                        <td><?php echo $row['availability']; ?></td>

                    </tr>

                <?php
                    }

                } else {

                    echo "<tr><td colspan='7' class='text-center'>No products found</td></tr>";
                }
                ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>