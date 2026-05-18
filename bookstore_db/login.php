<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $user['email']; // ✅ Save the correct email from DB

            echo "<script>
                localStorage.setItem('user_logged_in', 'true');
                localStorage.setItem('username', '".htmlspecialchars($username)."');
                const redirectPage = localStorage.getItem('redirect_after_login');
                if (redirectPage) {
                    localStorage.removeItem('redirect_after_login');
                    window.location.href = redirectPage;
                } else {
                    window.location.href = 'books.html';
                }
            </script>";
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - My Hidden Shelf</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <style>
        /* Layout and background styling */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            height: 100vh;
        }

        .left-side {
            width: 58%;
            background: url('images/IMG_1132.WEBP') no-repeat center center;
            background-size: cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
        }

        .store-name {
            font-family: 'Merriweather', serif;
            font-size: 42px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
        }

        .right-side {
            width: 46%;
            background-color: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 20px;
            color: #333;
        }

        .form-control {
            margin-bottom: 15px;
            padding: 12px;
            font-size: 14px;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        button[type="submit"] {
            background-color: #4f4f4f; /* Dark cool grey background */
            color: white; /* White text */
            font-size: 16px;
            padding: 12px 25px;
            width: 100%;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            font-weight: bold;
            letter-spacing: 1px;
        }

        button[type="submit"]:hover {
            background-color: #3a3a3a; /* Darker grey when hovered */
            transform: scale(1.05); /* Slightly increase the size on hover */
        }

        .error-message {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }

        .create-account {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }

        .create-account a {
            color: #2e7d32; /* Green link color */
            text-decoration: none;
        }

        .create-account a:hover {
            text-decoration: underline;
        }

        /* Responsive styling for smaller screens */
        @media (max-width: 768px) {
            .left-side, .right-side {
                width: 100%;
                height: auto;
                padding: 20px;
            }

            .store-name {
                font-size: 36px;
            }

            .login-container {
                width: 100%;
                max-width: 100%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<!-- Left Side: Store Name and Book Image -->
<div class="left-side">
    <div class="store-name">My Hidden Shelf</div>
    <h3>Your favorite place to buy and explore books.</h3>
</div>

<!-- Right Side: Login Form -->
<div class="right-side">
    <div class="login-container">
        <h2>Login</h2>
        <?php if (!empty($error)) echo "<p class='error-message'>$error</p>"; ?>
        <form method="POST" action="login.php">
            <input type="text" name="username" required placeholder="Username" class="form-control">
            <input type="password" name="password" required placeholder="Password" class="form-control">
            <button type="submit">Login</button>
        </form>
        <p class="create-account">Don't have an account? <a href="register.php">Create one</a></p>
    </div>
</div>

</body>
</html>
