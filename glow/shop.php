<?php
session_start();

// Redirect to login page if user is not logged in
if (!isset($_SESSION["user"])) {
    header("Location: login.html");
    exit();
}


/* ADD: DB connect + ensure cart array */
require_once __DIR__ . '/db_connect.php';

// Start the session
// Check if the add to cart button is clicked
if (isset($_POST["add_to_cart"])) {
  
    // Get the product ID from the form
    $product_id = $_POST["product_id"];
  
    // Get the product quantity from the form
    $product_quantity = $_POST["product_quantity"];

    // Initialize the cart session variable
    // if it does not exist
  //  if (!isset($_SESSION["cart"])) {
  //      $_SESSION["cart"] = [];
   //     header("location:cart.php");
        
  //  }

    // Add the product and quantity to the cart
    $_SESSION["cart"][$product_id] = $product_quantity;
    header("location:cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>GLOW</title>
    
    <style>
        body {font-family:cursive; margin: 0; padding: 0;background: #f0cef3ff }
        header {background: linear-gradient(to right, #d0a2ebff, #e7c375);color: white;padding: 10px 20px; }
        nav {padding: 10px;}
        nav a { color: white; margin-right: 15px; text-decoration: none; }
        nav a:hover { text-decoration: none; }
        main {padding: 20px; }
        ul.product{display: grid;grid-template-columns: repeat(3, 1fr);;gap: 24px;padding: 0;margin: 0;list-style: none; }
        ul.product{background: #f6e9ff;border: 1px solid #e5d0f5;border-radius: 12px;padding: 16px;}
        @media (max-width: 600px){
        ul.product{ grid-template-columns: 1fr; }
        ul.product img{width: 100%;height: 220px;object-fit: cover; display: block;border-radius: 8px;margin-bottom: 10px;}
        ul.product .price{font-weight: 700;margin: 6px 0 10px;}.product .actions{display: flex;gap: 8px;align-items: center;}
        div{unicode-bidi: isolate;}
        h2 {font-size: 32px; margin-top: 0;}
        h3 {font-size: 24px;margin-top: 0;}
  </style>
    </head>
    <body>
        <header>
            <h1 style="color: rgb(179, 73, 179); font-family: cursive;">Welcome <?php
            $user = $_SESSION["user"];
           echo $user["name"];
            ?> to GLOW!</h1>
        <nav>
                <a href="header.php">Home</a>
                <a href="shop.php">Shop</a>
                <a href="cart.php">Cart</a>
                <a href="logout.php">Logout</a>
        </nav>
        </header>
        <main>
            <div>
                <h2>Products</h2>
                <ul class="product">
                 <?php
                     $sql = "SELECT id, name, price, description, image FROM products ORDER BY id DESC";
                     $res = mysqli_query($conn, $sql);

                    if ($res && mysqli_num_rows($res) > 0) {
                     while ($p = mysqli_fetch_assoc($res)) {
                             $img = trim($p['image'] ?? '');
                            // If you store a full URL in `image`, use it; if it's just a filename, load from /images
                             $src = (preg_match('/^https?:\/\//', $img)) ? $img : 'images/' . $img;
                    ?>
                    <li class="product">
                        <h3><?php echo htmlspecialchars($p['name']); ?></h3>

                             <?php
                             $img = trim($p['image']); // e.g. "toner.jpg", "1.jpg"
                             // ?>
                            <img src="<?php echo htmlspecialchars($img); ?>"
                             alt="<?php echo htmlspecialchars($p['name']); ?>"
                             width="220" height="220"
                             loading="lazy" decoding="async">

                            <?php if (!empty($p['description'])): ?>
                            <p><?php echo htmlspecialchars($p['description']); ?></p>
                            <?php endif; ?>

                             <p><span>$<?php echo number_format((float)$p['price'], 2); ?></span></p>

                        <form method="post" action="shop.php" class="actions">
                            <input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>">
                           <label>Quantity:</label>
                           <input type="number" name="product_quantity" value="1" min="1" max="10" style="width:70px">
                           <button style="background-color: rgb(179, 73, 179);color:#fff; border: none;padding: 10px;cursor: pointer;border-radius: 8px;" onmouseover="this.style.background='#3e064e';"  onmouseout="this.style.background='rgb(179,73,179)';" type="submit" name="add_to_cart">Add to Cart</button>
                        </form>
                    </li>
                <?php
                    }
                    } else {
                        echo '<li>No products available.</li>';
                            }
                ?>
                 </ul>
             </div>
        </main>
        <footer>
            <p>&copy;2025 Glow shopping Website</p>
        </footer>
        <script src="shop.php"></script>
    </body>
</html>