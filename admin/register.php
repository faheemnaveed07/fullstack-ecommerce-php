<?php
include 'config/db.php';
$error_message = '';
$registration_success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $check_sql = "SELECT id FROM admins WHERE username = '$username'";
    $check_result = mysqli_query($conn, $check_sql);

    if (mysqli_num_rows($check_result) > 0) {
        $error_message = "Username already exists. Please choose another one.";
    } else {
        $sql = "INSERT INTO admins (username, password) VALUES ('$username', '$hashed_password')";
        if (mysqli_query($conn, $sql)) {
            $registration_success = true;
        } else {
            $error_message = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Registration</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
</head>
<body>
    <div class="auth-container">
        <div class="auth-animation">
            <lottie-player src="assets/animations/login-animation.json" background="transparent" speed="1" loop autoplay></lottie-player>
        </div>
        <div class="auth-form">
            <div class="form-style">
                <h2>Admin Registration</h2>
                <?php if (!empty($error_message)): ?>
                    <p class="alert alert-danger"><?php echo $error_message; ?></p>
                <?php endif; ?>
                <form action="register.php" method="POST">
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Register</button>
                </form>
                <p style="margin-top: 15px; text-align: center;">Already registered? <a href="login.php">Login here</a>.</p>
            </div>
        </div>
    </div>

    <?php if ($registration_success): ?>
    <script>
        var popup = document.createElement('div');
        popup.innerText = 'Registration Successful!';
        popup.classList.add('popup');
        document.body.appendChild(popup);
        popup.style.display = 'block';
        setTimeout(function() {
            popup.style.display = 'none';
            window.location.href = 'login.php';
        }, 1500);
    </script>
    <?php endif; ?>
</body>
</html>