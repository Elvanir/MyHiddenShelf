<?php
include 'db_connect.php';

$sql = "SELECT id, title, author, image, price, qty FROM bookStore2";
$result = $conn->query($sql);

$books = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
}
echo json_encode($books);
?>
