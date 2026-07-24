<?php
$host = "localhost";
$user = "sqluser";
$password = "password";
$database = "shp";  // This should match your `web.sql` database name


$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
