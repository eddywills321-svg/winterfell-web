<?php
include 'connection.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];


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
         header("Location: float_message.php");
        exit;
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
            <div id="chat-widget">
            <div id="chat-button">💬</div>

            <div id="chat-box">
                <div id="chat-header">
                    <span>Message Us</span>
                    <button id="chat-close">✕</button>
                </div>

                <form id="chat-form" method="post">
                    <input type="text" name="name" placeholder="Your Name" required>
                    <input type="email" name="email" placeholder="Your Email" required>
                    <input type="number" name="number" placeholder="Your Number" required>
                    <textarea name="message" placeholder="Type your message..." required></textarea>
                    <button type="submit" name="submit-btn">Send</button>
                </form>
            </div>
        </div>
            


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
    
        <script>
            const chatButton = document.getElementById("chat-button");
        const chatBox = document.getElementById("chat-box");
        const chatClose = document.getElementById("chat-close");

        chatButton.addEventListener("click", () => {
            chatBox.classList.add("open");
        });

        chatClose.addEventListener("click", () => {
            chatBox.classList.remove("open");
        });
        </script>
</body>
</html>