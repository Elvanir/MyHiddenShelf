<?php
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        $error = "Username or Email already exists!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - My Hidden Shelf</title>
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
            width: 50%;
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
            font-size: 48px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
        }

        .right-side {
            width: 50%;
            background-color: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .register-container {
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

        .login-link {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }

        .login-link a {
            color: #2e7d32; /* Green link color */
            text-decoration: none;
        }

        .login-link a:hover {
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

            .register-container {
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
    <p>Your favorite place to buy and explore books.</p>
</div>

<!-- Right Side: Register Form -->
<div class="right-side">
    <div class="register-container">
        <h2>Register</h2>
        <?php if (!empty($error)) echo "<p class='error-message'>$error</p>"; ?>
        <form method="POST" action="register.php">
            <input type="text" name="username" required placeholder="Username" class="form-control">
            <input type="email" name="email" required placeholder="Email" class="form-control">
            <input type="password" name="password" required placeholder="Password" class="form-control">
            <input type="password" name="confirm_password" required placeholder="Confirm Password" class="form-control">
            <button type="submit">Register</button>
        </form>
        <p class="login-link">Already have an account? <a href="login.php">Login</a></p>
    </div>
</div>

</body>
</html>
