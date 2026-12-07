<?php 

require "../models/User.php";

session_start();
$_SESSION['usernameErrMsg'] = "";
$_SESSION['passwordErrMsg'] = "";
$_SESSION['globalErrMsg'] = "";


if ($_SERVER['REQUEST_METHOD'] === "POST") {
	$username = htmlspecialchars($_POST['username']);
	$password = htmlspecialchars($_POST['password']);
	$_SESSION['holdusername'] = $username;


	if (empty($username)) && (empty($password))  {
		$_SESSION['globalErrMsg'] = "Please fill up the username and password  properly";
		header("Location: LoginIndexController.php");
	}
	else if (empty($username)) {
		$_SESSION['globalErrMsg'] = "Please fill up the username properly";
		header("Location: LoginIndexController.php");
	}
	else if (empty($password)) {
		$_SESSION['globalErrMsg'] = "Please fill up the password properly";
		header("Location: LoginIndexController.php");
	}
	
	else {
		$isValidUser = creadentialsMatch($username, $password);
		if ($isValidUser) {
			$_SESSION['username'] = $username;
			unset($_SESSION['holdusername']);
			
			header("Location: ../views/dashboard.php");
			exit();
		}
		else {
			$_SESSION['globalErrMsg'] = "Username or password does not match";
			header("Location: LoginIndexController.php");
		}
	}
}
else {
	$_SESSION['globalErrMsg'] = "Something went wrong";
	header("Location: LoginIndexController.php");
}
?>