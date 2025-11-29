<?php
include 'connection.php';
session_start();

// 1. Ensure order_id is provided
if (!isset($_GET['order_id'])) {
    die("Order ID missing");
}

$order_id = intval($_GET['order_id']);

// 2. Fetch order details
$stmt = $conn->prepare("SELECT * FROM `order`WHERE id=?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) die("Order not found");

// 3. Get payment status
$status = $order['payment_status']; // should be 'pending', 'completed', 'failed', etc.
$amount = $order['total_price'];
$customer_name = $order['name'];

// Example: directly update the order as paid (for testing)
$order_id = intval($_GET['order_id']);
$txn = $_GET['txn'] ?? "TEST_TXN";

// Update order in DB
$update = $conn->prepare("UPDATE   `order` SET payment_status='completed', transaction_id=? WHERE id=?");
if (!$update) {
    die("Prepare failed: " . $conn->error);
}else{
$update->bind_param("si", $txn, $order_id);
$update->execute();
$update->close();
 $_SESSION['toast_icon'] = 'success';
$_SESSION['toast_message'] = 'Payment complited Successfully!';
}

// Now payment_status.php will show success
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Status</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/main.css">
</head>
<body>
<?php include 'header.php'; ?>

<section class="dashboard">
<div class="box-container">
<div class="box">   
     <h2>Payment Status for Order #<?= $order_id ?></h2>
    <p><strong>Customer:</strong> <?= htmlspecialchars($customer_name) ?></p>
    <p><strong>Amount:</strong> <?= number_format($amount) ?> XAF</p>
    <p><strong>Status:</strong> 
        <?php 
        if ($status == 'completed') {
            echo '<span class="text-success">Completed</span>';
        } elseif ($status == 'pending') {
            echo '<span class="text-warning">Pending</span>';
        } else {
            echo '<span class="text-danger">Failed</span>';
        }
        ?>
    </p>

    <?php if ($status == 'completed'): ?>
        <p>Thank you! Your payment has been successfully processed.</p>
    <?php elseif ($status == 'pending'): ?>
        <p>Your payment is still pending. Please wait for confirmation. Refresh this page after a few minutes.</p>
    <?php else: ?>
        <p>Payment failed. You can try again from your <a href="checkout.php">checkout page</a>.</p>
    <?php endif; ?>
</div>
</div>
</section>

<?php include 'footer.php'; ?>
</body>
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
        </script>
</html>