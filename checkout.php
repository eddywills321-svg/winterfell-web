<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'connection.php';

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

// Place order
if (isset($_POST['order-btn'])) {

    ob_clean(); // 🔥 Prevents any output before redirect

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $number = trim($_POST['number']);
    $method = trim($_POST['method']);

    $address = mysqli_real_escape_string($conn,
        'flat no.' . $_POST['flat1'] . ', ' .
        $_POST['flat2'] . ', ' .
        $_POST['city'] . ', ' .
        $_POST['state'] . ', ' .
        $_POST['country'] . ', ' .
        $_POST['pin']
    );

    $placed_on = date('Y-m-d H:i:s');

    // Get cart items
    $cart_query = $conn->prepare("SELECT * FROM `cart` WHERE user_id=?");
    $cart_query->bind_param("i", $user_id);
    $cart_query->execute();
    $result = $cart_query->get_result();

    $cart_total = 0;
    $cart_product = [];

    while ($cart_item = $result->fetch_assoc()) {
        $cart_product[] = $cart_item['name'] . '(' . $cart_item['quantity'] . ')';
        $sub_total = $cart_item['price'] * $cart_item['quantity'];
        $cart_total += $sub_total;
    }

    if ($cart_total == 0) {
        $_SESSION['toast_icon'] = "warning";
        $_SESSION['toast_message'] = "Your cart is empty. Add items first.";
        header("Location: checkout.php");
        exit;
    }

    $total_products = implode(', ', $cart_product);

    $insert_stmt = $conn->prepare("INSERT INTO `order` 
        (user_id, name, email, number, method, address, total_products, total_price, placed_on, payment_status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $insert_stmt->bind_param(
        "ississsis",
        $user_id,
        $name,
        $email,
        $number,
        $method,
        $address,
        $total_products,
        $cart_total,
        $placed_on
    );
    $insert_stmt->execute();

    $order_id = $insert_stmt->insert_id;

    // Clear cart
    $delete_stmt = $conn->prepare("DELETE FROM `cart` WHERE user_id=?");
    $delete_stmt->bind_param("i", $user_id);
    $delete_stmt->execute();

    // 🔥 Redirect to payment page
    header("Location: payment.php?order_id=" . urlencode($order_id));
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <script defer src="js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/main.css">

    <title>Checkout</title>
</head>
<body>

<?php include 'header.php'; ?>
<?= $alert; ?>

<div class="banner">
    <div class="detail">
        <h1>Order</h1>
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit..</p>
        <a href="shop.php"><span>Back to </span>Shop</a>
    </div>
</div>

<div class="checkout-form">
    <h1 class="title">payment process</h1>

    <div class="display-order1">
        <div class="box-container1">
            <?php
            $select_cart = $conn->prepare("SELECT * FROM `cart` WHERE user_id=?");
            $select_cart->bind_param("i", $user_id);
            $select_cart->execute();
            $c_result = $select_cart->get_result();

            $grand_total = 0;

            if ($c_result->num_rows > 0) {
                while ($cart = $c_result->fetch_assoc()) {
                    $grand_total += $cart['price'] * $cart['quantity'];
            ?>
                    <div class="box">
                        <img src="img/<?php echo $cart['image']; ?>">
                        <span><?= $cart['name']; ?>(<?= $cart['quantity']; ?>)</span>
                    </div>
            <?php
                }
            }
            ?>
        </div>

        <span class="grand-total">Total Amount Payable: <?= $grand_total; ?> XAF</span>
    </div>

    <form action="" method="post">
        <div class="input-filed">
            <label>Your Name</label>
            <input type="text" name="name" required>
        </div>

        <div class="input-filed">
            <label>Your Number</label>
            <input type="number" name="number" required>
        </div>

        <div class="input-filed">
            <label>Your Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="input-filed">
            <label>Select Payment Method</label>
            <select name="method" required>
                <option disabled selected>Select payment method</option>
                <option value="orange">Orange Money</option>
                <option value="mtn">MTN MoMo</option>
                <option value="airtel">Airtel</option>
            </select>
        </div>

        <div class="input-filed">
            <label>Address Line 1</label>
            <input type="text" name="flat1" required>
        </div>

        <div class="input-filed">
            <label>Address Line 2</label>
            <input type="text" name="flat2" required>
        </div>

        <div class="input-filed">
            <label>City</label>
            <input type="text" name="city" required>
        </div>

        <div class="input-filed">
            <label>State</label>
            <input type="text" name="state" required>
        </div>

        <div class="input-filed">
            <label>Country</label>
            <select name="country" required>
                <option disabled selected>Select Country</option>
                <option value="cameroon">Cameroon</option>
                <option value="gabon">Gabon</option>
            </select>
        </div>

        <div class="input-filed">
            <label>Pin Code</label>
            <input type="text" name="pin" required>
        </div>

        <input type="submit" name="order-btn" class="btn" value="Order Now">
    </form>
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
                timer: 3000,
                timerProgressBar: true
            });
            <?php unset($_SESSION['toast_icon'], $_SESSION['toast_message']); ?>
            <?php endif; ?>
        </script>

</body>
</html>
