<?php
session_start();
include_once('config.php');

if (empty($_SESSION['username']) || $_SESSION['is_admin'] !== 'true') {
	die("Access denied.");
}

if (isset($_POST['submit'])) {

	$doctor_name = trim($_POST['doctor_name']);
	$specialization = trim($_POST['specialization']);
	$bio = trim($_POST['bio']);
	$phone = trim($_POST['phone']);
	$email = trim($_POST['email']);
	$available_days = trim($_POST['available_days']);
	$available_from = trim($_POST['available_from']);
	$available_to = trim($_POST['available_to']);

	$photoPath = null;

	if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {

	$allowed = ['jpg','jpeg','png','webp'];
	$ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

	if(!in_array($ext, $allowed)) {
		die("Only JPG, JPEG, PNG, WEBP allowed.");
	}

	$folder = "doctors/";
	if(!is_dir($folder)) {
		mkdir($folder, 0777, true);
	}

	$newName = "doctor_" . time() . "_" . rand(1000,9999) . "." . $ext;
	$dest = $folder . $newName;

	move_uploaded_file($_FILES['photo']['tmp_name'], $dest);

	$photoPath = $dest;
}

	$sql = "INSERT INTO doctors
			(doctor_name, specialization, bio, phone, email, available_days, available_from, available_to, photo)
			VALUES
			(:doctor_name, :specialization, :bio, :phone, :email, :available_days, :available_from, :available_to, :photo)";

	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':doctor_name', $doctor_name);
	$stmt->bindParam(':specialization', $specialization);
	$stmt->bindParam(':bio', $bio);
	$stmt->bindParam(':phone', $phone);
	$stmt->bindParam(':email', $email);
	$stmt->bindParam(':available_days', $available_days);
	$stmt->bindParam(':available_from', $available_from);
	$stmt->bindParam(':available_to', $available_to);
	$stmt->bindParam(':photo', $photoPath);

	$stmt->execute();

	header("Location: manage_doctors.php");
	exit;
}
?>
