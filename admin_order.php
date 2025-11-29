<?php

include 'connection.php';

if (isset($_SESSION['message'])) {
    echo '
    <div class="message">
        <span>' . $_SESSION['message'] . '</span>
        <i class="bi bi-x-circle" onclick="this.parentElement.remove()"></i>
    </div>';
    unset($_SESSION['message']); // prevent showing again on refresh
}

session_start();
$admin_id = $_SESSION['admin_name'];

if(!isset($admin_id)){
    header('location:login.php');
}

if(isset($_POST['logout'])){
    session_destroy();
    header('location:login.php');
}

// delete message from database
if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];

        $stmt = $conn->prepare("DELETE FROM `order` WHERE  id = ?") or die("prepare failed(check table): ".$conn->error);
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $_SESSION['toast_icon'] = 'success';
        $_SESSION['toast_message'] = 'Order Deleted Successfully!';
        header("Location: admin_order.php");
    exit;

}

//update payement status
if(isset($_POST['update_order'])){
    $order_id = $_POST['order_id'];
    $update_payment = $_POST['update_payment'];

    $update_query = $conn->prepare("UPDATE `order` SET  payment_status = ? WHERE id = ? ");
    $update_query->bind_param('si',$update_payment, $order_id);
    if(!$update_query){
        die("prepare failed(check table): ".$conn->error);
    }
    if($update_query->execute()){
        $_SESSION['toast_icon'] = 'success';
        $_SESSION['toast_message'] = 'Order Updated Successfully!';
        header('location:admin_order.php');
        exit;
    }else{
        echo"failed to update order: ".$conn->error;
    }

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>admin order</title>
</head>
<body>
            <?php
                 include'admin_header.php';
            ?>

            <div class="lin"></div>
            <section class="order-container">
                <h1 class="title">total orders</h1>
                <div class="box-container">
                    <?php

                    $select_oders = $conn->prepare("SELECT *FROM `order`") or die("prepare failed(check table): ".$conn->error);
                    //$select_oders->bind_param('i',$id);
                    $select_oders->execute();
                    $result = $select_oders->get_result();

                    if($result->num_rows>0){
                        while($fetch_oders = mysqli_fetch_assoc($result)){


                    ?>
                    <div class="box">
                        <p>user name: <span><?php echo $fetch_oders['name'];?></span></p>
                        <p>user id : <span><?php echo $fetch_oders['user_id'];?></span></p>
                        <p>placed on : <span><?php echo $fetch_oders['placed_on'];?></span></p>
                        <p>number : <span><?php echo $fetch_oders['number'];?></span></p>
                        <p>email : <span><?php echo $fetch_oders['email'];?></span></p>
                        <p>total price : <span><?php echo $fetch_oders['total_price'];?></span></p>
                        <p>payment method : <span><?php echo $fetch_oders['method'];?></span></p>
                        <p>address : <span><?php echo $fetch_oders['address'];?></span></p>
                        <p>totalproduct : <span><?php echo $fetch_oders['total_products'];?></span></p>
                        <form action="" method="post">
                            <input type="hidden" name="order_id" value="<?php echo $fetch_oders['id']; ?>">
                            <select name="update_payment" >
                                <option disabled selected><?php echo $fetch_oders['payment_status']?></option>
                                <option value="pending">pending</option>
                                <option value="complete">completed</option>
                            </select>
                            <input type="submit" name="update_order" value="update payment" class="update">
                            <a href="#" class="delete" data-id="<?php echo $fetch_oders['id']; ?> " id="delet">delete</a>
                        </form>

                    </div>
                    <?php
                        }
                    }else{
                                 echo'     
                                      <div class="empty">
                                            <p>no order available!</p>
                                     </div>';
                        }
                    ?>

                </div>
            </section>
            <div class="line"></div>
            <script type="text/javascript" src="js/script.js"></script>
        <!--------------------------sweet alert-------------------------->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
            <?php if (isset($_SESSION['toast_message'])): ?>
            Swal.fire({
            toast: true,
            icon: '<?php echo $_SESSION['toast_icon']; ?>',
            title: '<?php echo $_SESSION['toast_message']; ?>',
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
            });
            <?php unset($_SESSION['toast_icon'], $_SESSION['toast_message']); ?>
            <?php endif; ?>

            // Delete single item
            document.querySelectorAll('.delete').forEach(btn => {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    let id = this.getAttribute('data-id');

                    Swal.fire({
                        title: 'Remove Product?',
                        text: "This product will be deleted copmletely!.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Confirm',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "admin_order.php?delete=" + id;
                        }
                    });
                });
            });

        </script>
    
</body>
</html>