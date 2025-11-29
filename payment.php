<?php
session_start();
require 'connection.php';

// 1. Ensure order_id is provided
if (!isset($_GET['order_id'])) {
    die("No order specified.");
}

$order_id = intval($_GET['order_id']);

// 2. Fetch order details
$stmt = $conn->prepare("SELECT * FROM `order` WHERE id=?");
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Order not found.");
}

$order = $result->fetch_assoc();
$amount = $order['total_price'];
$phone = $order['number'];
$country = "CM"; // or "GA" if Gabon

// 3. Temporary token (sandbox/testing)
$bearerToken = "eyJraWQiOiIxIiwiYWxnIjoiRVMyNTYifQ.eyJ0dCI6IkFBVCIsInN1YiI6IjEzMzQ5IiwibWF2IjoiMSIsImV4cCI6MjA3OTc5MDg1NywiaWF0IjoxNzY0MjU4MDU3LCJwbSI6IkRBRixQQUYiLCJqdGkiOiI1ZDNiNjMyMi1lYWQwLTQ5ZmQtYjU2OC03MTliNTk4YTgyYWIifQ.kpsG16QtXVvogKjPvsEdAnVt_UKzIjAPQJAd6fZQMmVWqbnQaMgvH6s-nECb7t59YwY8sc3FsAeiWTO9WjWeCQ";

// 4. Simulate API request (no real call yet)
$transactionId = "TEST-" . time();

// 5. Store in session (or DB) to simulate flow
$_SESSION['transactionId'] = $transactionId;

// 6. Redirect to a payment status page as if it was successful
header("Location: payment_status.php?order_id=$order_id&status=success&txn=$transactionId");
exit;
?>