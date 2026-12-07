<?php 
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login Form</title>
</head>
<body>

    <form action="../controllers/LoginController.php" method="post" novalidate>

        Username:
        <input 
            type="text" 
            name="username" 
            value="<?php echo htmlspecialchars($_SESSION['holdUsername'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
        >

        Password:
        <input type="password" name="password">

        <input type="submit" value="Login">

        <?php
            echo $_SESSION['globalErrMsg'] ?? "";
            unset($_SESSION['globalErrMsg']);
        ?>

    </form>

</body>
</html>