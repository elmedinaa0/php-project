<?php
session_start();
include_once('config.php');

if(empty($_SESSION['username'])) {
	header("Location: login.php");
	exit;
}

$sql = "SELECT * FROM doctors ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>ClinicCare - Doctors</title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

	<style>
		body {
			background: linear-gradient(to right, #e3f2fd, #ffffff);
		}

		.navbar {
			box-shadow: 0 4px 10px rgba(0,0,0,0.1);
		}
		.navbar-custom {
   			 background-color: #6f42c1 !important;
		}
		.footer-custom {
    		background-color: #6f42c1 !important;
    		color: white;
		}

		.hero {
			background: linear-gradient(135deg, #0d6efd, #0dcaf0);
			color: white;
			padding: 60px 20px;
			border-radius: 15px;
			margin-bottom: 40px;
			text-align: center;
		}

		.card {
			border: none;
			border-radius: 15px;
			transition: all 0.3s ease;
			box-shadow: 0 5px 15px rgba(0,0,0,0.08);
		}

		.card:hover {
			transform: translateY(-8px);
			box-shadow: 0 10px 25px rgba(0,0,0,0.15);
		}

		.card img {
			border-top-left-radius: 15px;
			border-top-right-radius: 15px;
		}

		.btn-primary {
			border-radius: 25px;
			padding: 8px 20px;
		}

		.footer {
			margin-top: 60px;
			padding: 20px;
			background: #212529;
			color: white;
			text-align: center;
		}
	</style>
</head>

<body>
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

<div class="container mt-4">

	<div class="hero">
		<h1>Find The Best Doctors</h1>
		<p class="lead">Book your appointment easily and quickly</p>
	</div>

	<h3 class="mb-4 text-center">Available Doctors</h3>

	<div class="row">
		<?php foreach($doctors as $d): ?>
			<div class="col-md-4 mb-4">
				<div class="card h-100">

					<?php if(!empty($d['photo']) && file_exists($d['photo'])): ?>
						<img src="<?= htmlspecialchars($d['photo']) ?>"
							 class="card-img-top img-fluid"
							 style="height:240px; object-fit:contain; background:#f8f9fa;">
					<?php else: ?>
						<div class="d-flex align-items-center justify-content-center"
							 style="height:220px;background:#f8f9fa;">
							<span class="text-muted">No photo available</span>
						</div>
					<?php endif; ?>

					<div class="card-body text-center">
						<h5 class="card-title fw-bold">
							<?= htmlspecialchars($d['doctor_name']) ?>
						</h5>

						<p class="text-muted">
							<?= htmlspecialchars($d['specialization']) ?>
						</p>

						<a href="doctor_details.php?id=<?= $d['id'] ?>"
						   class="btn btn-primary w-100">
							View & Book Appointment
						</a>
					</div>

				</div>
			</div>
		<?php endforeach; ?>
	</div>

</div>

<div class="footer">
	© <?= date("Y") ?> ClinicCare | Healthcare System
</div>

</body>
</html>
