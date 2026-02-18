<?php
session_start();
include_once('config.php');

if(isset($_POST['submit']))
{
	$username = trim($_POST['username']);
	$password = $_POST['password'];

	if(empty($username) || empty($password)){
		die("Please fill all fields.");
	}

	$sql = "SELECT id, emri, username, email, password, is_admin FROM users WHERE username=:username";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':username', $username);
	$stmt->execute();
	$user = $stmt->fetch(PDO::FETCH_ASSOC);

	if(!$user) die("User not found.");
	if(!password_verify($password, $user['password'])) die("Invalid password.");

	$_SESSION['id'] = $user['id'];
	$_SESSION['emri'] = $user['emri'];
	$_SESSION['username'] = $user['username'];
	$_SESSION['email'] = $user['email'];
	$_SESSION['is_admin'] = $user['is_admin'];

	if($user['is_admin'] === 'true'){
		header("Location: home.php");
	} else {
		header("Location: home.php");
	}
	exit;
}
?>
