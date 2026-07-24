<?php
session_start();

// Check if user is logged in
$user_name = "Guest";
if (isset($_SESSION['user']['name'])) {
    $user_name = htmlspecialchars($_SESSION['user']['name']);
}

// Initialize cart if not exists
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
    <style>
        body {font-family:cursive; margin: 0; padding: 0;background: #f4e9f5ff }
        header {background: linear-gradient(to right, #d0a2ebff, #e7c375);color: white;padding: 10px 20px; }
        nav {padding: 10px;}
        nav a { color: white; margin-right: 15px; text-decoration: none; }
        nav a:hover { text-decoration: none; }
        nav ul { margin: 0;padding: 0;list-style: none; }
        nav li {display: inline-block;margin-right: 20px;}
        main {padding: 20px; }
        table { border-collapse: collapse; width:60%; margin: 0 auto;}
        th, td { text-align: left; padding: 8px; }
        th { background-color: #dddddd; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        footer { background-color: white; color: black; padding: 10px; text-align: center; margin-bottom: 0px; }
        .actions{ display:flex;justify-content:center;margin-top:12px;}
        .button{ display:inline-flex;align-items:center;justify-content:center;padding:8px 12px;background:#a406ff;color:#fff;border:none;border-radius:6px;cursor:pointer;font-family:cursive;text-decoration:none;transition:background .2s;}
        .button:hover { background:  #3e064e; }
    </style>
</head>
<body>
    <header>
        <h1><?php echo $user_name; ?> Shopping Cart</h1>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="shop.php">Products</a></li>
            <li><a href="">Contact Us</a></li>
            <li><a href="cart.php">Cart</a></li>
        </ul>
    </nav>
    </header>

    <main>
        <section>
            <?php
            if (count($_SESSION['cart']) === 0) {
                echo "<p>Your cart is empty!</p>";
            } else {
                // Database connection
                $conn = new mysqli("localhost", "sqluser", "password", "shp");
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                $total = 0;
                echo "<table>";
                echo "<tr><th>Product Name</th><th>Quantity</th><th>Price</th><th>Total</th></tr>";

                foreach ($_SESSION['cart'] as $product_id => $quantity) {
                    $product_id = (int)$product_id;
                    $quantity = (int)$quantity;

                    $sql = "SELECT * FROM products WHERE id = $product_id";
                    $result = $conn->query($sql);

                    if ($result && $result->num_rows > 0) {
                        $row = $result->fetch_assoc();
                        $name = htmlspecialchars($row['name']);
                        $price = (float)$row['price'];
                        $item_total = $quantity * $price;
                        $total += $item_total;

                        echo "<tr>";
                        echo "<td>$name</td>";
                        echo "<td>$quantity</td>";
                        echo "<td>$price $</td>";
                        echo "<td>$item_total $</td>";
                        echo "</tr>";
                    }
                }

                // Display total
                echo "<tr>";
                echo "<td colspan='3'><strong>Total:</strong></td>";
                echo "<td><strong>$total $</strong></td>";
                echo "</tr>";
                echo "</table>";
                echo '<div class="actions">
        <form action="checkout.php" method="post">
          <button type="submit" class="button">Checkout</button>
        </form>
      </div>';

                $conn->close();
            }
            ?>
        </section>
    </main>

    <footer>
        <p>&COPY;2025 Glow shopping Website</p>
    </footer>
</body>
</html>
