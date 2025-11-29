<?php
include 'connection.php';
session_start();
$admin_id = $_SESSION['admin_name'];

if(!isset($admin_id)){
    header('location:login.php');
}

if(isset($_POST['logout'])){
    session_destroy();
    header('location:login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>admin pannel</title>
</head>
<body>
    <div class="wave-bg"></div>
    <?php
    include'admin_header.php';
    ?>
<script type="text/javascript" src="js/script.js"></script>
<div class="line4"></div>
<section class="dashboard">
    <div class="box-container">
        <div class="box">
                <?php 
                $total_pendings = 0;
                $total_orders = 0;
                $select_pendings = mysqli_query($conn,"SELECT total_price, payment_status FROM `order` WHERE payment_status = 'pending'")
                or die('query failed: '.$conn->error);
                while ($fetch_pending = mysqli_fetch_assoc($select_pendings)){
                    $total_pendings += $fetch_pending['total_price'];
                    $total_orders++; // count each pending order
                }
                ?>
                <p>orders counts: <?php echo $total_orders; ?></p>
                <h3><?php echo $total_pendings; ?> XAF</h3>
                <p>total pendings</p>
        </div>
        <div class="box">
             <?php 
                    $total_completes = 0;
                    $total_orders = 0;

                    $select_completes = mysqli_query($conn, "SELECT total_price, payment_status FROM `order` WHERE payment_status = 'complete'")
                     or die('query failed');

                     while ($fetch_completes = mysqli_fetch_assoc($select_completes)) {
                    $total_completes += $fetch_completes['total_price'];
                    $total_orders++; // count each completed order
                    }
                ?>
                <p>orders counts: <?php echo $total_orders; ?></p>
                <h3><?php echo $total_completes; ?> XAF</h3>
                 <p>Total completes</p>
        </div>

        <div class="box">
                <?php 
                $select_orders = mysqli_query($conn,"SELECT * FROM `order` ")
                or die('query failed');
                $num_of_orders = mysqli_num_rows($select_orders);
                
                ?>
                <h3><?php echo $num_of_orders; ?>/-</h3>
                <p>total order placed</p>
        </div>
        <div class="box">
                <?php 

                $select_products = mysqli_query($conn,"SELECT * FROM `products` ")
                or die('query failed');
                $num_of_products = mysqli_num_rows($select_products); 
                ?>
                <h3><?php echo $num_of_products; ?>/-</h3>
                <p>total products added</p>
        </div>
        <div class="box">
                <?php 

                $select_users = mysqli_query($conn,"SELECT * FROM `users` WHERE user_type ='user' ")
                or die('query failed');
                $num_of_users = mysqli_num_rows($select_users);
                ?>
                <h3><?php echo $num_of_users; ?>/-</h3>
                <p>total users</p>
        </div>
        <div class="box">
                <?php 

                $select_admins = mysqli_query($conn,"SELECT * FROM `users` WHERE user_type ='admin' ")
                or die('query failed');
                $num_of_admins = mysqli_num_rows($select_admins);
                ?>
                <h3><?php echo $num_of_admins; ?>/-</h3>
                <p>total admins</p>
        </div>
        <div class="box">
                <?php 

                $select_users = mysqli_query($conn,"SELECT * FROM `users` ")
                or die('query failed');
                $num_of_users = mysqli_num_rows($select_users);
                ?>
                <h3><?php echo $num_of_users; ?>/-</h3>
                <p>total registered users</p>
        </div>
        <div class="box">
                <?php 

                $select_messages = mysqli_query($conn,"SELECT * FROM `message`  ")
                or die('query failed');
                $num_of_messages = mysqli_num_rows($select_messages);
                ?>
                <h3><?php echo $num_of_messages; ?>/-</h3>
                <p>new messages</p>
        </div>

    </div>
</section>
    
</body>
</html>