<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];

    $stmt = $conn->prepare("SELECT qty FROM bookStore2 WHERE title = ?");
    $stmt->bind_param("s", $title);
    $stmt->execute();

    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        echo $row['qty'];
    } else {
        echo 0;
    }
}
?>
