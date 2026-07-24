<?php
include 'db_connect.php';   
include 'header.php';           // Common header + nav
?>


<main>
    <h2 style="font-family:cursive; font: size 30px;text-align:center;color: #3e064e;">Featured Products</h2>

    <div class="product-list">
        <?php
        // Fetch products from database
        $query = "SELECT * FROM products LIMIT 8";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($product = mysqli_fetch_assoc($result)) {
                echo '<div class="product">';
                echo '<img src="' . htmlspecialchars($product['image']) . '" alt="' . htmlspecialchars($product['name']) . '">';
                echo '<h3>' . $product['name'] . '</h3>';
                echo '<p>Price: $' . $product['price'] . '</p>';
                echo '<a href="cart.php?add=' . $product['id'] . '" class="btn">Add to Cart</a>';
                echo '</div>';
            }
        } else {
            echo "<p>No products available.</p>";
        }

        mysqli_close($conn);
        ?>
    </div>
</main>

<?php include 'footer.php'; ?>
