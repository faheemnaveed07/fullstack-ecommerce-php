<?php
session_start();

// If the admin_id session is not set, redirect to the login page
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>