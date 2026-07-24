<html>

<head>
    <style>
      
        body { font-family:cursive; margin: 0; padding: 0;background: #f4e9f5ff }
        
        
        h1 {
           
        color:  #3e064e;
        font-size: 2.5em;
        text-align: center;
        margin-top: 50px;
        }
            
        
        
        p {
            color: #333;
            font-size: 1.2em;
            text-align: center;
            margin-top: 20px;
        }
        a {
        color:#3e064e;
        text-decoration: none;
        text-align: center;
    }
    
        a:hover {
        text-decoration: none;
    }
    .actions{
     display:flex;
     justify-content:center;
     gap:12px;
     margin-top:16px;
    }

        
        
    </style>
</head>


<?php
   // Start the session
    session_start();
// Database connection
$conn = new mysqli("localhost", "sqluser", "password", "shp"); 
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Collect form data safely
$name       = $_POST['name'] ?? '';
$email      = $_POST['email'] ?? '';
$address    = $_POST['address'] ?? '';
$city       = $_POST['city'] ?? '';
$zip        = $_POST['zip'] ?? '';
$accholder = $_POST['accholder'] ?? '';
$cardnumber = $_POST['cardnumber'] ?? '';


// Insert into database using prepared statement
$stmt = $conn->prepare("INSERT INTO checkout_orders 
    (name, email, address, city, zip, accholder, cardnumber) 
    VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $name, $email, $address, $city, $zip, $accholder, $cardnumber);
$stmt->execute();
$stmt->close();
$conn->close();

 // Retrieve the customer name from the session variable
    if (isset($_SESSION['user'])) {
        $user = $_SESSION['user'];
        $customerName = $user['name'];
    } else {
        $customerName = "Valued Customer";
    }

 // Display the thank you message
    echo "<h1>Thank You, $customerName!</h1>";
    echo 
"<p>Your order has been received and will be delivered soon.</p>";
    ?>

<div class="actions">
  <a class="btn" href="index.php">Go To Home</a>
  <a class="btn" href="logout.php">Logout</a>
</div>


</html>