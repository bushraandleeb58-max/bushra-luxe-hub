<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $image = mysqli_real_escape_string($conn, $_POST['image_url']);

    $sql = "INSERT INTO products (product_name, price, image_url) VALUES ('$name', '$price', '$image')";

    if (mysqli_query($conn, $sql)) {
        echo "Product uploaded successfully! <a href='add_product.php'>Add another</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>