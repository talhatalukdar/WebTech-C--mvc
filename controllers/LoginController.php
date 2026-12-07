
<?php 

require "../models/User.php";

session_start();

$_SESSION['usernameErrMsg'] = "";
$_SESSION['passwordErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $_SESSION['holdUsername'] = $username;

    if (empty($username) && empty($password)) {
        $_SESSION['globalErrMsg'] = "Please fill up the username and password properly";
        header("Location: LoginIndexController.php");
        exit();
    }
    else if (empty($username)) {
        $_SESSION['globalErrMsg'] = "Please fill up the username properly, password is ok";
        header("Location: LoginIndexController.php");
        exit();
    }
    else if (empty($password)) {
        $_SESSION['globalErrMsg'] = "Please fill up the password properly, username is ok";
        header("Location: LoginIndexController.php");
        exit();
    }
    else {

        $isValidUser = creadentialsMatch($username, $password);

        if ($isValidUser) {

            $_SESSION['username'] = $username;

            unset($_SESSION['holdUsername']);

            header("Location: ../views/dashboard.php");
            exit();
        }
        else {

            $_SESSION['globalErrMsg'] = "Username or password does not match";

            header("Location: LoginIndexController.php");
            exit();
        }
    }
}
else {

    $_SESSION['globalErrMsg'] = "Something went wrong";

    header("Location: LoginIndexController.php");
    exit();
}
?>
