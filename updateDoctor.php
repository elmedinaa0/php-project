<?php
session_start();
include_once('config.php');

if (empty($_SESSION['username']) || $_SESSION['is_admin'] !== 'true') {
	die("Access denied.");
}

if (isset($_POST['submit'])) {

	$id = (int)$_POST['id'];
	$doctor_name = trim($_POST['doctor_name']);
	$specialization = trim($_POST['specialization']);
	$bio = trim($_POST['bio']);
	$phone = trim($_POST['phone']);
	$email = trim($_POST['email']);
	$available_days = trim($_POST['available_days']);
	$available_from = trim($_POST['available_from']);
	$available_to = trim($_POST['available_to']);
	$old_photo = isset($_POST['old_photo']) ? $_POST['old_photo'] : null;

	if ($id <= 0) {
		die("Invalid doctor.");
	}

	// Default keep existing photo
	$photoPath = $old_photo;

	// ✅ If a new photo is uploaded -> upload + delete old file
	if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {

		$allowed = ['jpg', 'jpeg', 'png', 'webp'];
		$ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

		if (!in_array($ext, $allowed)) {
			die("Only JPG, JPEG, PNG, WEBP images are allowed.");
		}

		if ($_FILES['photo']['size'] > 2 * 1024 * 1024) { // 2MB
			die("Image too large. Max 2MB.");
		}

		$folder = "doctors/";
		if (!is_dir($folder)) {
			mkdir($folder, 0777, true);
		}

		$newName = "doctor_" . time() . "_" . rand(1000, 9999) . "." . $ext;
		$dest = $folder . $newName;

		if (!move_uploaded_file($_FILES['photo']['tmp_name'], $dest)) {
			die("Failed to upload image.");
		}

		// Delete old photo file if exists
		if (!empty($old_photo) && file_exists($old_photo)) {
			unlink($old_photo);
		}

		$photoPath = $dest;
	}

	$sql = "UPDATE doctors SET
				doctor_name=:doctor_name,
				specialization=:specialization,
				bio=:bio,
				phone=:phone,
				email=:email,
				available_days=:available_days,
				available_from=:available_from,
				available_to=:available_to,
				photo=:photo
			WHERE id=:id";

	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':id', $id);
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
