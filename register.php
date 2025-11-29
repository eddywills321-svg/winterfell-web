<?php
include 'connection.php';

// Check database connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['submit-btn'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $cpassword = trim($_POST['cpassword']);

    // Prepare statement to check if user exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    if (!$stmt) {
        die("Prepare failed (check table name!): " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows>0) {
        $message[] = 'User already exists';
    } else {
        if ($password != $cpassword) {
            $message[] = 'Passwords do not match';
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Prepare insert statement
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            if (!$stmt) {
                die("Insert prepare failed: " . $conn->error);
            }

            $stmt->bind_param("sss", $name, $email, $hashed_password);
            $stmt->execute();

            $message[] = 'registered successfully';
            header('Location: login.php');
            exit();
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

    <title>Register Page</title>
</head>
<body>

    <section class="form-container1">
        <?php
                if(isset($message)){
                    foreach ($message as $msg){
                        echo '
                        
                            <div class="message">
                                <span>'.$msg.'</span>
                                <i class="bi bi-x-circle" onclick="this.parentElement.remove()"></i>
                            </div>
                        ';
                    }
                }
            ?>
        <form  method="post">
            <h1>register now</h1>
            
           <div class="form-group1">
               <input type="text" name="name" placeholder="Enter Your Name" required>
            </div>
            <div class="form-group1">
               <input type="email" name="email" placeholder="Enter Your Email" required>
            </div>
            <div class="form-group1">
               <input type="password" name="password" placeholder="Enter Your Password" required>
            </div>
            <div class="form-group1">
                <input type="password" name="cpassword" placeholder="Confirm Your Password" required>
            </div> 
            <input type="submit" name="submit-btn" value="register now" class="btn">
            <p>already have an account ? <a href="login.php">login now</a></p>
        </form>
        
    </section>
</body>
</html>