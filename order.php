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
        <h1>Order</h1>
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit..</p>
        <a href="shop.php"><span>Back to </span>Shop</a>
    </div>
</div>
<div class="order-section">
    <div class="box-container">
     <?php
        
        $select_order = $conn->prepare("SELECT * FROM `order` WHERE user_id = ?")or die("prepare failed(check table): ".$conn->error);
        $select_order->bind_param("i", $user_id);
        $select_order->execute();
        $result = $select_order->get_result();

        if ($result->num_rows > 0) {
         while ($fetch_orders = $result->fetch_assoc()) {
    ?>       
                <div class="box">
                    <p>user name: <span><?php echo $fetch_orders['name']; ?></span></p>
                    <p>user id: <span><?php echo $fetch_orders['user_id']; ?></span></p>
                    <p>placed on: <span><?php echo $fetch_orders['placed_on']; ?></span></p>
                    <p>number: <span><?php echo $fetch_orders['number']; ?></span></p>
                    <p>email: <span><?php echo $fetch_orders['email']; ?></span></p>
                    <p>total price: <span><?php echo $fetch_orders['total_price']; ?></span></p>
                    <p>payment method: <span><?php echo $fetch_orders['method']; ?></span></p>
                    <p>address: <span><?php echo $fetch_orders['address']; ?></span></p>
                    <p>your order: <span><?php echo $fetch_orders['total_products']; ?></span></p>
                    <p>total price: <span><?php echo $fetch_orders['total_price']; ?></span></p>
                    <p>payment status: <span><?php echo $fetch_orders['payment_status']; ?></span></p>
                </div>

                <?php
               
                        }
                    } else {
                        echo '<p class="empty">Your order is empty!</p>';
                    }
                ?>
    </div>
</div>
<div class="line"></div>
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