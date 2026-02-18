<?php
$user="root";
$pass="";
$server="localhost";
$dbname="clinic_system";

try {
	$conn = new PDO("mysql:host=$server;dbname=$dbname;charset=utf8mb4", $user, $pass);
	$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
	echo "error: " . $e->getMessage();
}
?>
