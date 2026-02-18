<?php
session_start();
include_once('config.php');

if(empty($_SESSION['username']) || $_SESSION['is_admin'] !== 'true'){
	die("Access denied.");
}

if(isset($_POST['submit'])) {
	$id = (int)$_POST['id'];
	$emri = trim($_POST['emri']);
	$username = trim($_POST['username']);
	$email = trim($_POST['email']);

	if($id <= 0) die("Invalid user.");

	$sql = "UPDATE users SET emri=:emri, username=:username, email=:email WHERE id=:id";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':id', $id);
	$stmt->bindParam(':emri', $emri);
	$stmt->bindParam(':username', $username);
	$stmt->bindParam(':email', $email);
	$stmt->execute();

	header("Location: admin_dashboard.php");
	exit;
}
?>
