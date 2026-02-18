<?php
// admin_nav.php
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['username']) || $_SESSION['is_admin'] !== 'true') {
	header("Location: login.php");
	exit;
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
	<div class="container">
		<a class="navbar-brand" href="admin_dashboard.php">Admin Panel</a>

		<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
			<span class="navbar-toggler-icon"></span>
		</button>

		<div class="collapse navbar-collapse" id="adminNav">
			<div class="navbar-nav ms-auto">
				<a class="nav-link" href="home.php">Home</a>
				<a class="nav-link" href="admin_dashboard.php">Users</a>
				<a class="nav-link" href="manage_doctors.php">Manage Doctors</a>
				<a class="nav-link" href="addDoctor.php">Add Doctor</a>
				<a class="nav-link" href="appointments.php">Appointments</a>
				<a class="nav-link" href="logout.php">Logout</a>
			</div>
		</div>
	</div>
</nav>
