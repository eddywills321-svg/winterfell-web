<?php
// For debugging — keep enabled while testing
file_put_contents("pawa_log.txt", "Incoming: " . file_get_contents("php://input") . "\n", FILE_APPEND);

header("Content-Type: application/json");

// Read incoming webhook
$data = json_decode(file_get_contents("php://input"), true);

// If nothing received
if (!$data) {
    echo json_encode(["status" => "no_data"]);
    exit;
}

// EXAMPLE STRUCTURE:
// $data["externalId"] → your order_id
// $data["status"] → "SUCCESSFUL", "FAILED", etc.

$order_id = $data["externalId"] ?? null;
$status = $data["status"] ?? null;

if ($order_id && $status) {

    include 'connection.php';

    // Update payment status in DB
    $stmt = $conn->prepare("UPDATE `order` SET payment_status=? WHERE id=?");
    $stmt->bind_param("si", $status, $order_id);
    $stmt->execute();
}

echo json_encode(["received" => true]);
?>