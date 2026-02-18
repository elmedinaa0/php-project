<?php
session_start();
if(empty($_SESSION['username'])) { header("Location: login.php"); exit; }
if($_SESSION['is_admin'] !== 'true') die("Access denied.");
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Add Doctor</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<style>
		.card img{
		height:240px;
		width:100%;
		object-fit:contain;
		background:#f8f9fa;
		padding:5px;
	}
	</style>
</head>
<body class="bg-light">
<?php include_once('admin_nav.php'); ?>

<div class="container mt-4" style="max-width:900px;">
	<h3>Add Doctor</h3>

	<form action="insertDoctor.php" method="POST" enctype="multipart/form-data" class="card p-4">
>
		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Doctor Name</label>
				<input type="text" name="doctor_name" class="form-control" required>
			</div>
			<div class="col-md-6 mb-3">
				<label class="form-label">Specialization</label>
				<input type="text" name="specialization" class="form-control" required>
			</div>
		</div>

		<div class="mb-3">
			<label class="form-label">Bio</label>
			<textarea name="bio" class="form-control" rows="4"></textarea>
		</div>

		<div class="row">
			<div class="col-md-4 mb-3">
				<label class="form-label">Phone</label>
				<input type="text" name="phone" class="form-control">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Email</label>
				<input type="email" name="email" class="form-control">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Doctor Photo</label>
				<input type="file" name="photo" class="form-control" accept="image/*">

			</div>
		</div>

		<div class="row">
			<div class="col-md-4 mb-3">
				<label class="form-label">Available Days</label>
				<input type="text" name="available_days" class="form-control" placeholder="Mon,Tue,Wed">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">From</label>
				<input type="time" name="available_from" class="form-control">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">To</label>
				<input type="time" name="available_to" class="form-control">
			</div>
		</div>

		<button type="submit" name="submit" class="btn btn-primary w-100">Add Doctor</button>
	</form>

	<div class="mt-3">
		<a href="manage_doctors.php">Back to Doctors List</a> | <a href="admin_dashboard.php">Admin Dashboard</a>
	</div>
</div>
</body>
</html>
