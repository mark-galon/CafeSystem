<?php
session_start();
include '../includes/config.php';

$category_query = mysqli_query($conn, "SELECT * FROM categories");

if(isset($_POST['save'])){

    $product_name = $_POST['product_name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $availability = $_POST['availability'];
    
    $image = $_FILES['image']['name'];
    $temp_name = $_FILES['image']['tmp_name'];

    move_uploaded_file($temp_name,
    "../assets/images/$image");

    $query = "INSERT INTO products
    (product_name, category_id, price, stock, image, availability)

    VALUES

    ('$product_name','$category_id','$price',
    '$stock','$image','$availability')";

    mysqli_query($conn, $query);

    header("Location: products.php");
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Add Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header">
            <h3>Add Product</h3>
        </div>

        <div class="card-body">

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">

                    <label>Product Name</label>

                    <input type="text"
                           name="product_name"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label>Category</label>

                    <select name="category_id"
                            class="form-control"
                            required>

                        <option value="">Select Category</option>

                        <?php while($cat = mysqli_fetch_assoc($category_query)){ ?>

                            <option value="<?php echo $cat['id']; ?>">
                                <?php echo $cat['category_name']; ?>
                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Price</label>

                    <input type="number"
                           step="0.01"
                           name="price"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label>Stock</label>

                    <input type="number"
                           name="stock"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label>Image</label>

                    <input type="file"
                           name="image"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label>Availability</label>

                    <select name="availability"
                            class="form-control">

                        <option>Available</option>
                        <option>Unavailable</option>

                    </select>

                </div>

                <button type="submit"
                        name="save"
                        class="btn btn-success">
                        Save Product
                </button>

                <a href="products.php"
                   class="btn btn-secondary">
                   Back
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>