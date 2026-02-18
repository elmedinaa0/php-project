<?php
session_start();
include_once('config.php');

if(empty($_SESSION['username'])) {
	header("Location: login.php");
	exit;
}

$isAdmin = (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === 'true');

if($isAdmin) {
	$sql = "SELECT a.id, a.appointment_date, a.appointment_time, a.reason, a.status,
				   d.doctor_name, u.email AS patient_email
			FROM appointments a
			INNER JOIN doctors d ON d.id = a.doctor_id
			INNER JOIN users u ON u.id = a.user_id
			ORDER BY a.created_at DESC";
	$stmt = $conn->prepare($sql);
	$stmt->execute();
	$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
	$user_id = (int)$_SESSION['id'];
	$sql = "SELECT a.appointment_date, a.appointment_time, a.reason, a.status,
				   d.doctor_name
			FROM appointments a
			INNER JOIN doctors d ON d.id = a.doctor_id
			WHERE a.user_id=:user_id
			ORDER BY a.created_at DESC";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':user_id', $user_id);
	$stmt->execute();
	$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Clinic System - Appointments</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php
// ✅ Show correct navbar
if($isAdmin){
	include_once('admin_nav.php');
} else { ?>
	<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="home.php">ClinicCare</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="home.php">Home</a>
                <a class="nav-link" href="doctors.php">Doctors</a>
                <a class="nav-link" href="appointments.php">Appointments</a>
                <a class="nav-link text-warning" href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</nav>
<?php } ?>

<div class="container mt-4">
	<h3 class="mb-3"><?= $isAdmin ? "All Appointment Requests" : "My Appointments" ?></h3>

	<table class="table table-bordered">
		<thead>
			<tr>
				<th>Doctor</th>
				<?php if($isAdmin): ?><th>Patient Email</th><?php endif; ?>
				<th>Date</th>
				<th>Time</th>
				<th>Reason</th>
				<th>Status</th>
				<?php if($isAdmin): ?><th>Actions</th><?php endif; ?>
			</tr>
		</thead>
		<tbody>
			<?php foreach($rows as $r): ?>
				<tr>
					<td><?= htmlspecialchars($r['doctor_name']) ?></td>
					<?php if($isAdmin): ?><td><?= htmlspecialchars($r['patient_email']) ?></td><?php endif; ?>
					<td><?= htmlspecialchars($r['appointment_date']) ?></td>
					<td><?= htmlspecialchars($r['appointment_time']) ?></td>
					<td><?= htmlspecialchars($r['reason']) ?></td>
					<td><?= htmlspecialchars(ucfirst($r['status'])) ?></td>

					<?php if($isAdmin): ?>
						<td>
							<a class="btn btn-success btn-sm" href="approveAppointment.php?id=<?= (int)$r['id'] ?>">Approve</a>
							<a class="btn btn-danger btn-sm" href="declineAppointment.php?id=<?= (int)$r['id'] ?>">Decline</a>
						</td>
					<?php endif; ?>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>

</body>
</html>
