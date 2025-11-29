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

        $stmt = $conn->prepare("DELETE FROM `users` WHERE  id = ?") or die("prepare failed(check table): ".$conn->error);
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $_SESSION['toast_icon'] = 'success';
        $_SESSION['toast_message'] = 'User removed Successfully!';
        header("Location: admin_user.php");
    exit;
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>admin user</title>
</head>
<body>
            <?php
                 include'admin_header.php';
            ?>

            <div class="lin"></div>
            <section class="message-container">
                <h1 class="title">total users account</h1>
                <div class="box-container">
                    <?php

                    $select_users = $conn->prepare("SELECT *FROM `users`") or die("prepare failed(check table): ".$conn->error);
                    //$select_users->bind_param('i',$id);
                    $select_users->execute();
                    $result = $select_users->get_result();

                    if($result->num_rows>0){
                        while($fetch_users = mysqli_fetch_assoc($result)){



                    ?>
                    <div class="box">
                        <p>user id: <span><?php echo $fetch_users['id'];?></span></p>
                        <p>name : <span><?php echo $fetch_users['name'];?></span></p>
                        <p>email : <span><?php echo $fetch_users['email'];?></span></p>
                        <p>user_type: <span style="color: <?php if($fetch_users['user_type'] == 'admin'){echo 'orange';}?>;"> <?php echo $fetch_users['user_type'];?></span></p>
                        <a href="#" class="delete" data-id="<?php echo $fetch_users['id']; ?> ">delete</a>

                    </div>
                    <?php
                        }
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
                        text: "This User will be deleted copmletely!.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Confirm',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "admin_user.php?delete=" + id;
                        }
                    });
                });
            });

        </script>
    
</body>
</html>