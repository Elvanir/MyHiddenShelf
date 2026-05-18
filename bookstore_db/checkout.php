<?php
include 'db_connect.php';
session_start();

$username = isset($_SESSION['username']) ? $_SESSION['username'] : null;
$email = isset($_SESSION['email']) ? $_SESSION['email'] : null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cart_data = json_decode($_POST['cart_data'], true);

    if (!$cart_data || count($cart_data) === 0) {
        echo "Cart is empty or invalid.";
        exit();
    }

    $cart_items = [];
    foreach ($cart_data as $item) {
        $title = $item['title'];
        if (!isset($cart_items[$title])) {
            $cart_items[$title] = [
                'title' => $title,
                'author' => $item['author'],
                'price' => $item['price'],
                'quantity' => 1
            ];
        } else {
            $cart_items[$title]['quantity'] += 1;
        }
    }

    foreach ($cart_items as $item) {
        $title = $item['title'];
        $qty_requested = $item['quantity'];

        $stockCheck = $conn->prepare("SELECT qty FROM bookStore2 WHERE title = ?");
        $stockCheck->bind_param("s", $title);
        $stockCheck->execute();
        $stockResult = $stockCheck->get_result();

        if ($row = $stockResult->fetch_assoc()) {
            if ($row['qty'] < $qty_requested) {
                echo "<script>
                    alert('Not enough stock for \"$title\".');
                    window.location.href = 'cart.html';
                </script>";
                exit();
            }
        } else {
            echo "<script>
                alert('Book \"$title\" not found.');
                window.location.href = 'cart.html';
            </script>";
            exit();
        }
    }

    foreach ($cart_items as $item) {
        $title = $item['title'];
        $author = $item['author'];
        $price = $item['price'];
        $qty = $item['quantity'];

        for ($i = 0; $i < $qty; $i++) {
            $stmt = $conn->prepare("INSERT INTO orders (username, email, book_title, book_author, book_price) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssd", $username, $email, $title, $author, $price);
            $stmt->execute();
        }

        $updateStmt = $conn->prepare("UPDATE bookStore2 SET qty = qty - ? WHERE title = ?");
        $updateStmt->bind_param("is", $qty, $title);
        $updateStmt->execute();
    }

    $confirmation = strtoupper(uniqid("ORD"));

    echo <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation - My Hidden Shelf</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0fdf4; color: #2e7d32; display: flex; flex-direction: column; align-items: center; padding: 50px; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); max-width: 500px; text-align: center; }
        h2 { color: #2e7d32; }
        .confirmation { font-weight: bold; font-size: 20px; margin: 20px 0; color: #1b5e20; }
        a { display: inline-block; margin-top: 20px; padding: 12px 20px; background-color: #2e7d32; color: white; text-decoration: none; border-radius: 6px; font-weight: bold; }
        a:hover { background-color: #256429; }
    </style>
</head>
<body>
    <div class="card">
        <h2>✅ Thank you for your purchase!</h2>
        <p>Your order has been placed successfully.</p>
        <div class="confirmation">Confirmation #: $confirmation</div>
        <a href="books.html" onclick="clearCart()">← Continue Shopping</a>
    </div>
    <script>
        function clearCart() {
            localStorage.removeItem('cart');
        }
        clearCart();
    </script>
</body>
</html>
HTML;
} else {
    echo "Invalid request.";
}
?>
