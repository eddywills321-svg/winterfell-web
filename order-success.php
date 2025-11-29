<?php
include 'connection.php';

// Simulate webhook payload
$payload = [
    "transactionId" => "TXN123456",  // example transaction ID
    "externalId"    => 1,            // your order ID
    "status"        => "completed"   // or "failed"
];

// Extract order ID from payload
$order_id = intval($payload['externalId']);
$status = $payload['status'];

// Update order in database
$stmt = $conn->prepare("UPDATE `order` SET payment_status=? WHERE id=?");
$stmt->bind_param("si", $status, $order_id);

if ($stmt->execute()) {
    echo "Order #$order_id status updated to '$status'.";
} else {
    echo "Failed to update order: " . $conn->error;
}
?>