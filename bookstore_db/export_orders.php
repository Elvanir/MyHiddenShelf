<?php
include 'db_connect.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=orders.csv');

$output = fopen('php://output', 'w');
fputcsv($output, array('Customer Name', 'Email', 'Book Title', 'Book Author', 'Book Price'));

$sql = "SELECT * FROM orders";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['customer_name'], $row['customer_email'], $row['book_title'], $row['book_author'], $row['book_price']]);
}

fclose($output);
?>