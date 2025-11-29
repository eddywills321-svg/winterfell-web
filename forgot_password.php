<?php
include 'connection.php';

// Include PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

if(isset($_POST['submit'])){
    $email = trim($_POST['email']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $token = bin2hex(random_bytes(50));
        $expire_time = date("Y-m-d H:i:s", strtotime("+30 minutes"));

        $conn->query("UPDATE users SET reset_token='$token', reset_expires='$expire_time' WHERE email='$email'");

         $reset_link = "http://localhost/bookstor/img/reset_password.php?token=$token";

        /* ✉️ START: PHPMailer section */
        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'eddywills321@gmail.com';       // your Gmail
            $mail->Password   = 'ipai owau ktsf sjma';          // your Google app password
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            // Recipients
            $mail->setFrom('eddywills321@gmail.com', 'Eddy Wills Bookstore');
            $mail->addAddress($email);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Request';
            $mail->Body    = "
                <h3>Password Reset</h3>
                <p>We received a request to reset your password. Click below to set a new one:</p>
                <p><a href='$reset_link'>$reset_link</a></p>
                <p>This link expires in 30 minutes.</p>
            ";

            $mail->send();
            echo "<p style='color:green;'>Reset link sent to your email address.</p>";
        } catch (Exception $e) {
            echo "<p style='color:red;'>Email could not be sent. Error: {$mail->ErrorInfo}</p>";
        }
        /* ✉️ END: PHPMailer section */

    } else {
        echo "<p style='color:red;'>Email not found.</p>";
    }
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
<form method="POST">
    <h2>Forgot Password</h2>
        <div class="form-group1">
            <input type="email" name="email" placeholder="Enter Your Email" required>
        </div>
    <input type="submit" name="submit" value="Send Reset Link" class="btn">
    <p><a href="login.php">login</a></p>
</form>
</section>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>

