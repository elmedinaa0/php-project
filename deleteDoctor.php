<?php
session_start();
include_once('config.php');

if(empty($_SESSION['username']) || $_SESSION['is_admin'] !== 'true'){
	die("Access denied.");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id <= 0) die("Invalid doctor.");

$sql = "DELETE FROM doctors WHERE id=:id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();

header("Location: manage_doctors.php");
exit;
?>
