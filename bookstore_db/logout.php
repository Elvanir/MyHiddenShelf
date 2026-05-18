<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logging out...</title>
</head>
<body>

<script>
    // Limpar localStorage
    localStorage.removeItem('user_logged_in');
    localStorage.removeItem('username');

    // Redirecionar para login
    window.location.href = 'books.html'; // ou 'books.html' se quiser
</script>

</body>
</html>
