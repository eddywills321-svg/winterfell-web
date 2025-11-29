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

        $stmt = $conn->prepare("DELETE FROM `message` WHERE  id = ?") or die("prepare failed(check table): ".$conn->error);
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $_SESSION['toast_icon'] = 'success';
        $_SESSION['toast_message'] = 'Message Deleted Successfully!';
    header("Location: admin_message.php");
    exit;
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>admin message</title>
</head>
<body>
            <?php
                 include'admin_header.php';
            ?>

            <div class="lin"></div>
            <section class="message-container">
                <h1 class="title">unread messages</h1>
                <div class="box-container">
                    <?php

                    $select_message = $conn->prepare("SELECT *FROM `message`") or die("prepare failed(check table): ".$conn->error);
                    //$select_message->bind_param('i',$id);
                    $select_message->execute();
                    $result = $select_message->get_result();

                    if($result->num_rows>0){
                        while($fetch_message = mysqli_fetch_assoc($result)){



                    ?>
                    <div class="box">
                        <p>user id: <span><?php echo $fetch_message['id'];?></span></p>
                        <p>name : <span><?php echo $fetch_message['name'];?></span></p>
                        <p>email : <span><?php echo $fetch_message['email'];?></span></p>
                        <details class="detail-box">message: <?php echo $fetch_message['message'];?> </details>
                        <a href="#" class="delete" data-id="<?php echo $fetch_message['id']; ?> ">delete</a>
                    </div>
                    <?php
                        }
                    }else{
                                 echo'     
                                      <div class="empty">
                                            <p>no messages available!</p>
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
                        text: "This message will be deleted copmletely!.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Confirm',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "admin_message.php?delete=" + id;
                        }
                    });
                });
            });

        </script>
    
</body>
</html>