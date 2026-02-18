<?php
session_start();
include_once('config.php');

if(empty($_SESSION['username'])) {
	header("Location: login.php");
	exit;
}

if(!isset($_GET['id'])) die("Doctor not selected.");

$id = (int)$_GET['id'];
$_SESSION['doctor_id'] = $id;

$sql = "SELECT * FROM doctors WHERE id=:id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();
$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$doctor) die("Doctor not found.");
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Clinic System - Doctor Details</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
	<div class="container">
		<a class="navbar-brand" href="home.php">ClinicCare</a>
		<div class="navbar-nav ms-auto">
			<a class="nav-link" href="home.php">Doctors</a>
			<a class="nav-link" href="appointments.php">My Appointments</a>
			<a class="nav-link" href="logout.php">Logout</a>
		</div>
	</div>
</nav>

<div class="container mt-4">
	<div class="card p-4">

		<div class="row">
			<!-- ✅ Photo -->
			<div class="col-md-4 mb-3">
				<?php if(!empty($doctor['photo']) && file_exists($doctor['photo'])): ?>
					<img src="<?= htmlspecialchars($doctor['photo']) ?>"
						class="img-fluid rounded"
						style="max-height:320px; width:100%; object-fit:contain; background:#f8f9fa;">

				<?php else: ?>
					<div class="border rounded d-flex align-items-center justify-content-center"
						 style="height:280px; background:#f7f7f7;">
						<span class="text-muted">No photo</span>
					</div>
				<?php endif; ?>
			</div>

			<!-- ✅ Details -->
			<div class="col-md-8">
				<h3><?= htmlspecialchars($doctor['doctor_name']) ?></h3>
				<p><b>Specialization:</b> <?= htmlspecialchars($doctor['specialization']) ?></p>
				<p><b>Phone:</b> <?= htmlspecialchars($doctor['phone'] ?? '-') ?></p>
				<p><b>Email:</b> <?= htmlspecialchars($doctor['email'] ?? '-') ?></p>
				<p>
					<b>Available:</b>
					<?= htmlspecialchars($doctor['available_days'] ?? '-') ?>,
					<?= htmlspecialchars($doctor['available_from'] ?? '-') ?> - <?= htmlspecialchars($doctor['available_to'] ?? '-') ?>
				</p>
				<p><?= nl2br(htmlspecialchars($doctor['bio'] ?? '')) ?></p>
			</div>
		</div>

		<hr>
		<h5>Request an Appointment</h5>

		<form action="createAppointment.php" method="POST">
			<div class="row">
				<div class="col-md-4 mb-3">
					<label class="form-label">Date</label>
					<input type="date" name="appointment_date" class="form-control" required>
				</div>
				<div class="col-md-4 mb-3">
					<label class="form-label">Time</label>
					<input type="time" name="appointment_time" class="form-control" required>
				</div>
				<div class="col-md-4 mb-3">
					<label class="form-label">Reason</label>
					<input type="text" name="reason" class="form-control" required>
				</div>
			</div>

			<button type="submit" name="submit" class="btn btn-success w-100">Submit Request</button>
		</form>

	</div>
</div>
</body>
</html>
