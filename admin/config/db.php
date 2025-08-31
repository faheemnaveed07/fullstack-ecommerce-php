<?php

// Database connection variables
$servername = "localhost";
$username = "root";
$password = ""; // XAMPP mein password default mein khali hota hai
$dbname = "ecommerce_db";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: Agar aap chahein to connection successful ka message de sakte hain
// echo "Connected successfully";

?>