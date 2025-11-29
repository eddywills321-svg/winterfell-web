<?php
include 'connection.php';

session_start(); // needed if you want to store user session after login
$message = [];

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['login-btn'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Prepare statement to get user by email
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $message[] = "No user found with this email";
    } else {
        $user = $result->fetch_assoc();
        // Verify password
if(password_verify($password, $user['password'])) {
    if($user['user_type'] == 'user') {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        header("Location: index.php");
        exit();
    } elseif($user['user_type'] == 'admin') {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_name'] = $user['name'];
        $_SESSION['admin_email'] = $user['email'];
        header("Location: admin_pannel.php");
        exit();
    }
} else {
    $message[] = "Incorrect password";
}

    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- bootstrap link--->
    <link rel="stylesheet" href="css\bootstrap.min.css">
    <!-- Bootstrap Icons CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script defer src="js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css\style.css">

    <title>Login Page</title>
</head>
<body>
<section class="form-container1">
    <?php
    if (isset($message) && count($message) > 0) {
        foreach ($message as $msg) {
            echo '<div class="message">
                    <span>'.$msg.'</span>
                    <i class="bi bi-x-circle" onclick="this.parentElement.remove()"></i>
                  </div>';
        }
    }
    ?>
    <form method="post">
        <h1>login</h1>
            <div class="form-group1">
               <input type="email" name="email" placeholder="Enter Your Email" required>
            </div>
            <div class="form-group1">
               <input type="password" name="password" placeholder="Enter Your Password" required>
            </div>
        

        <input type="submit" name="login-btn" value="Login" class="btn">
        <p>don't have an account? <a href="register.php">Register now <span><br><a href="forgot_password.php">Forgot your password?</a></span></a> </p>
        

    </form>
</section>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
