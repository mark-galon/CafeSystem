<?php
session_start();
include '../includes/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
}

$id = $_GET['id'];

$query = "DELETE FROM products WHERE id=$id";

mysqli_query($conn, $query);

header("Location: products.php");
?>