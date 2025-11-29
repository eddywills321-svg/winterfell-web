<?php
include 'connection.php';
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Logout
if (isset($_POST['logout'])) {
    session_destroy();
    header('location: login.php');
    exit;
}
if (isset($_POST['submit-btn'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $number = trim($_POST['number']);
    $message = trim($_POST['message']);

    // Prepare statement to check if user exists
    $stmt = $conn->prepare("SELECT * FROM `message` WHERE name =? AND email = ? AND number = ? AND message = ?");
    if (!$stmt) {
        die("Prepare failed (check table name!): " . $conn->error);
    }

    $stmt->bind_param("ssss",$name, $email,$number, $message);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows>0) {
        $message[] = 'message already exists';
    } else {

            // Prepare insert statement
            $stmt = $conn->prepare("INSERT INTO  `message` (user_id, name, email, number,message) VALUES (?, ?, ?, ?,?)");
            if (!$stmt) {
                die("Insert prepare failed: " . $conn->error);
            }

            $stmt->bind_param("issss",$user_id,$name, $email,$number, $message);
            $stmt->execute();

            $_SESSION['toast_icon'] = 'success';
            $_SESSION['toast_message'] = 'Message Sent Sucessfully!';
            
        }
         $stmt->close();
         header("Location: contact.php");
        exit;
    }

   

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- --------------------Bootstrap Icons CSS---------------------------- -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script defer src="js/bootstrap.bundle.min.js"></script>
     <!-- --------------------Bootstrap CSS Link---------------------------- -->
        <link rel="stylesheet" href="css/main.css">

 
    <title>cart page</title>
</head>
<body>
<?php include 'header.php'; ?>

<div class="banner-t">
    <div class="detail-t">
        <h1>Contact</h1>
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit..</p>
        <a href="shop.php"><span>Back to </span>Shop</a>
    </div>
</div>
<!-----------------------------contact------------->
         <div class="services">
            <div class="row">
                <div class="box">
                    <img src="img/search1.png" alt="">
                    <div>
                        <h1>Free Reliable Shipping </h1> 
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque, reprehenderit blanditiis? Fugiat </p>
                    </div>
                </div>
                <div class="box">
                    <img src="img/sea2.png" alt="">
                    <div>
                        <h1>Money Back & Guarantee</h1>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque, reprehenderit blanditiis? Fugiat </p>
                    </div>
                </div>
                <div class="box">
                    <img src="img/search.png" alt="">
                    <div>
                        <h1>Online support 24/7</h1>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque, reprehenderit blanditiis? Fugiat </p>
                    </div>
                </div>
            </div>
         </div>
         <div class="lin"></div>
         <div class="form-container">
            <h1 class="title">leave a message</h1>
            <form action="" method="post">
                <div class="input-filed">
                    <label for="">your name</label>
                    <input type="text" name="name">
                </div>
                <div class="input-filed">
                    <label for="">your email</label>
                    <input type="email" name="email">
                </div>
                <div class="input-filed">
                    <label for="">number</label>
                    <input type="number" name="number">
                </div>
                <div class="input-filed">
                    <label for="">your message</label>
                    <textarea name="message" id=""></textarea>
                </div>
                <button type="submit" name="submit-btn">send message</button>
            </form>
         </div>
         <div class="lin"></div>
         <div class="address">
            <h1 class="title">our contact</h1>
            <div class="row">
                <div class="box">
                    <i class="bi bi-map-fill"></i>
                    <div>
                        <h4>address</h4>
                        <p>Douala Cameroun Bonamoussadi santa luccia</p>
                    </div>
                </div>
                <div class="box">
                    <i class="bi bi-telephone-fill"></i>
                    <div>
                        <h4>phone number</h4>
                        <p>+237 694902309/ +237 677329809</p>
                    </div>
                </div>
                <div class="box">
                    <i class="bi bi-envelope-fill"></i>
                    <div>
                        <h4>email</h4>
                        <p>bookstore@gmail.com</p>
                    </div>
                </div>
            </div>
         </div>
        <?php include 'footer.php'; ?>

        <script type="text/javascript" src="js/script2.js"></script>
        <!--------------------------sweet alert-------------------------->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
// SweetAlert toast messages
<?php if (isset($_SESSION['toast_message'])): ?>
Swal.fire({
    toast: true,
    icon: '<?php echo $_SESSION['toast_icon']; ?>',
    title: '<?php echo $_SESSION['toast_message']; ?>',
    position: 'top-end',
    showConfirmButton: false,
    timer: 2400,
    timerProgressBar: true
});
<?php unset($_SESSION['toast_icon'], $_SESSION['toast_message']); ?>
<?php endif; ?>
</script>
</body>
</html>