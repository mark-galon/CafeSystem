<?php
session_start();
include '../includes/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
}

$id = $_GET['id'];

$category_query = mysqli_query($conn, "SELECT * FROM categories");

$product_query = mysqli_query($conn,
"SELECT * FROM products WHERE id=$id");

$product = mysqli_fetch_assoc($product_query);

if(isset($_POST['update'])){

    $product_name = $_POST['product_name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $availability = $_POST['availability'];

    if($_FILES['image']['name'] != ""){

        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp,
        "../assets/images/$image");

        $query = "UPDATE products SET 
        product_name='$product_name',
        category_id='$category_id',
        price='$price',
        stock='$stock',
        image='$image',
        availability='$availability'
        WHERE id=$id";

    } else {

        $query = "UPDATE products SET 
        product_name='$product_name',
        category_id='$category_id',
        price='$price',
        stock='$stock',
        availability='$availability'
        WHERE id=$id";
    }

    mysqli_query($conn, $query);

    header("Location: products.php");
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header">
            <h3>Edit Product</h3>
        </div>

        <div class="card-body">

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">

                    <label>Product Name</label>

                    <input type="text"
                           name="product_name"
                           value="<?php echo $product['product_name']; ?>"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Category</label>

                    <select name="category_id"
                            class="form-control">

                        <?php while($cat = mysqli_fetch_assoc($category_query)){ ?>

                            <option value="<?php echo $cat['id']; ?>"
                                <?php if($cat['id']==$product['category_id']) echo "selected"; ?>>

                                <?php echo $cat['category_name']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Price</label>

                    <input type="number"
                           name="price"
                           value="<?php echo $product['price']; ?>"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Stock</label>

                    <input type="number"
                           name="stock"
                           value="<?php echo $product['stock']; ?>"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Change Image</label>

                    <input type="file"
                           name="image"
                           class="form-control">

                    <img src="../assets/images/<?php echo $product['image']; ?>"
                         width="80"
                         class="mt-2">

                </div>

                <div class="mb-3">

                    <label>Availability</label>

                    <select name="availability"
                            class="form-control">

                        <option <?php if($product['availability']=="Available") echo "selected"; ?>>
                            Available
                        </option>

                        <option <?php if($product['availability']=="Unavailable") echo "selected"; ?>>
                            Unavailable
                        </option>

                    </select>

                </div>

                <button type="submit"
                        name="update"
                        class="btn btn-primary">
                        Update Product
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