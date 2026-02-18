<?php
session_start();
include_once('config.php');

if(empty($_SESSION['username'])) {
	header("Location: login.php");
	exit;
}

if(!isset($_POST['submit'])) die("Invalid request.");

$user_id = (int)$_SESSION['id'];
$doctor_id = isset($_SESSION['doctor_id']) ? (int)$_SESSION['doctor_id'] : 0;

$appointment_date = $_POST['appointment_date'];
$appointment_time = $_POST['appointment_time'];
$reason = trim($_POST['reason']);

if($doctor_id <= 0) die("Doctor not selected.");

$checkSql = "SELECT id FROM appointments
			 WHERE doctor_id=:doctor_id AND appointment_date=:d AND appointment_time=:t
			 AND status IN ('pending','approved')";
$check = $conn->prepare($checkSql);
$check->bindParam(':doctor_id', $doctor_id);
$check->bindParam(':d', $appointment_date);
$check->bindParam(':t', $appointment_time);
$check->execute();
if($check->fetch()){
	die("This time slot is already booked/pending. Choose another time.");
}

$sql = "INSERT INTO appointments(user_id, doctor_id, appointment_date, appointment_time, reason, status)
		VALUES (:user_id, :doctor_id, :appointment_date, :appointment_time, :reason, 'pending')";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':user_id', $user_id);
$stmt->bindParam(':doctor_id', $doctor_id);
$stmt->bindParam(':appointment_date', $appointment_date);
$stmt->bindParam(':appointment_time', $appointment_time);
$stmt->bindParam(':reason', $reason);
$stmt->execute();

header("Location: appointments.php");
exit;
?>
