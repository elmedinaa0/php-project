<?php
include_once('config.php');

if(isset($_POST['submit']))
{
	$emri = trim($_POST['emri']);
	$username = trim($_POST['username']);
	$email = trim($_POST['email']);
	$tempPass = $_POST['password'];
	$tempConfirm = $_POST['confirm_password'];

	if(empty($emri) || empty($username) || empty($email) || empty($tempPass) || empty($tempConfirm)) {
		die("Please fill all fields.");
	}
	if($tempPass !== $tempConfirm) {
		die("Passwords do not match.");
	}

	$hashedPassword = password_hash($tempPass, PASSWORD_DEFAULT);

	$checkSql = "SELECT id FROM users WHERE username=:username OR email=:email";
	$check = $conn->prepare($checkSql);
	$check->bindParam(':username', $username);
	$check->bindParam(':email', $email);
	$check->execute();
	if($check->fetch()) {
		die("Username or Email already exists.");
	}

	$sql = "INSERT INTO users(emri, username, email, password, is_admin)
			VALUES (:emri, :username, :email, :password, 'false')";

	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':emri', $emri);
	$stmt->bindParam(':username', $username);
	$stmt->bindParam(':email', $email);
	$stmt->bindParam(':password', $hashedPassword);
	$stmt->execute();

	header("Location: login.php");
	exit;
}
?>
