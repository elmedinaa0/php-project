<?php
session_start();
include_once('config.php');

if(empty($_SESSION['username']) || $_SESSION['is_admin'] !== 'true'){
	die("Access denied.");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id <= 0) die("Invalid doctor.");

$sql = "SELECT * FROM doctors WHERE id=:id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();
$d = $stmt->fetch();

if(!$d) die("Doctor not found.");
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Edit Doctor</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include_once('admin_nav.php'); ?>

<div class="container mt-4" style="max-width:900px;">
	<h3>Edit Doctor</h3>

	<form action="updateDoctor.php" method="POST" enctype="multipart/form-data" class="card p-4">
		<input type="hidden" name="id" value="<?= $d['id'] ?>">
		<input type="hidden" name="old_photo" value="<?= htmlspecialchars($d['photo']) ?>">

		<div class="row">
			<div class="col-md-6 mb-3">
				<label class="form-label">Doctor Name</label>
				<input type="text" name="doctor_name" class="form-control" value="<?= htmlspecialchars($d['doctor_name']) ?>" required>
			</div>
			<div class="col-md-6 mb-3">
				<label class="form-label">Specialization</label>
				<input type="text" name="specialization" class="form-control" value="<?= htmlspecialchars($d['specialization']) ?>" required>
			</div>
		</div>

		<div class="mb-3">
			<label class="form-label">Bio</label>
			<textarea name="bio" class="form-control" rows="4"><?= htmlspecialchars($d['bio'] ?? '') ?></textarea>
		</div>

		<div class="row">
			<div class="col-md-4 mb-3">
				<label class="form-label">Phone</label>
				<input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($d['phone'] ?? '') ?>">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">Email</label>
				<input type="email" name="email" class="form-control" value="<?= htmlspecialchars($d['email'] ?? '') ?>">
			</div>
		</div>

		<div class="mb-3">
			<label class="form-label">Current Photo</label><br>
			<?php if(!empty($d['photo'])): ?>
				<img src="<?= htmlspecialchars($d['photo']) ?>" width="150" class="mb-2">
			<?php else: ?>
				<p>No photo uploaded</p>
			<?php endif; ?>
		</div>

		<div class="mb-3">
			<label class="form-label">Change Photo</label>
			<input type="file" name="photo" class="form-control" accept="image/*">
		</div>

		<div class="row">
			<div class="col-md-4 mb-3">
				<label class="form-label">Available Days</label>
				<input type="text" name="available_days" class="form-control" value="<?= htmlspecialchars($d['available_days'] ?? '') ?>">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">From</label>
				<input type="time" name="available_from" class="form-control" value="<?= htmlspecialchars($d['available_from'] ?? '') ?>">
			</div>
			<div class="col-md-4 mb-3">
				<label class="form-label">To</label>
				<input type="time" name="available_to" class="form-control" value="<?= htmlspecialchars($d['available_to'] ?? '') ?>">
			</div>
		</div>

		<button type="submit" name="submit" class="btn btn-primary">Save Changes</button>
		<a href="manage_doctors.php" class="btn btn-secondary">Cancel</a>
	</form>
</div>
</body>
</html>
