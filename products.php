<?php
include 'db.php';
$query = "SELECT * FROM products";
$result = mysqli_query($conn, $query);
?>

<div class="product-grid">
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <div class="product-card">
            <h3><?php echo $row['product_name']; ?></h3>
            <p>Price: $<?php echo $row['price']; ?></p>
            <button>Add to Cart</button>
        </div>
    <?php } ?>
</div>