<?php
include 'db_connect.php';

$sql = "SELECT * FROM orders ORDER BY created_at DESC";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    echo $row['customer_name'] . " - " . $row['book_title'] . "<br>";
}
?>