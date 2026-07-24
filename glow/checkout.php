<!DOCTYPE html>
<html>

<head>
    <title>Checkout Page</title>
    <link rel="stylesheet" 
          type="text/css" 
          href="checkout.css">
</head>
<style>
    body { font-family:cursive; margin: 0; padding: 0;background: #f4e9f5ff }
    header {background: linear-gradient(to right, #d0a2ebff, #e7c375);color: white; padding: 10px 20px; }
    
    nav ul {
        margin: 0;
        padding: 0;
        list-style: none;

    }
    
    nav li {
        display: inline-block;
        margin-right: 20px;
    }
    
    nav a {
        color: #ffffff;
        text-decoration: none;
    }
    
    nav a:hover {
        text-decoration: none;
    }
    
    .container{
       max-width:600px;
       margin:32px auto;
       background: linear-gradient(to right, #d0a2ebff, #e7c375);
       border:1px solid #edd5f8;
       border-radius:16px;
       padding:24px 28px;
       box-shadow:0 12px 28px rgba(62,6,78,.10);
     }
    
    h1 {
        color:  #3e064e;
        font-size: 32px;
        margin-bottom: 20px;
    }
    
    h2 {
        color: #3e064e;
        font-size: 24px;
        margin-bottom: 10px;
    }
    
    label {
        display: block;
        margin-bottom: 5px;
        color: #666666;
    }
    
    input[type="text"],
    input[type="email"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #cccccc;
        border-radius: 5px;
        margin-bottom: 10px;
        font-size: 16px;
    }
    
    input[type="submit"] {
        background-color:  #a406ff;
        color: #ffffff;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        font-family: cursive;
        font-size: 16px;
        cursor: pointer;
    }
    
    input[type="submit"]:hover {
        background-color:  #3e064e;
    }
    
    footer {
        background-color: white;
        color: #0e0000ff;
        padding: 20px;
        text-align: center;
    }
    
</style>

<body>
    <header>
        <nav>
            <ul>
                <li>
                    <a href="shop.php">Home</a>
                </li>
                <li>
                    <a href="shop.php">Shop</a>
                </li>
                <li>
                    <a href="cart.php">Cart</a>
                </li>
                <li>
                    <a href=
"">Contact</a>
                
                       </li>
            </ul>
        </nav>
    </header>
    <section class=" container">
        <h1>Checkout</h1>
        <form action="thanks.php" method="post">
            <h2>Billing Information</h2>
            <label for="name">Name:</label>
            <input type="text" 
                   id="name"
                   name="name" required>

            <label for="email">Email:</label>
            <input type="email" 
                   id="email" 
                   name="email" required>

            <label for="address">Address:</label>
            <input type="text" 
                   id="address" 
                   name="address" required>

            <label for="city">City:</label>
            <input type="text" 
                   id="city" 
                   name="city" required>

            <label for="zip">Zip Code:</label>
            <input type="text" 
                   id="zip"
                   name="zip" required>

            <h2>Payment Information</h2>
            <label for="accholder">Mobile Financial Account: (Bkash/Rocket/Nagad/Cash On Delivery) </label>
            <input type="text" id="cardholder" 
                   name="accholder" required>

            <label for="cardnumber">Number:</label>
            <input type="text" 
                   id="cardnumber" 
                   name="cardnumber" required 
                   pattern="\d{11}" required=>


            <input type="submit" 
                   value="Place Order">
        </form>
    </section>

    <footer>
        <p>&copy; 2023 GFG Shopping Web Application</p>
    </footer>
</body>

</html>