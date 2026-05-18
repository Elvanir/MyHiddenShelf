<?php
session_start();
if (!isset($_SESSION['username'])) {
    http_response_code(401); // Unauthorized
    echo json_encode(["error" => "Not logged in"]);
    exit();
}

include 'db_connect.php';
$username = $_SESSION['username'];

$sql = "SELECT book_title, book_author, book_price, order_date FROM orders WHERE username = ? ORDER BY order_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();
$purchases = [];

while ($row = $result->fetch_assoc()) {
    $purchases[] = $row;
}

header('Content-Type: application/json');
echo json_encode($purchases);
