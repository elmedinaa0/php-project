<?php
session_start();
include_once('config.php');

if(empty($_SESSION['username'])) {
	header("Location: login.php");
	exit;
}
if($_SESSION['is_admin'] !== 'true'){
	die("Access denied.");
}

$sql = "SELECT * FROM doctors ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$doctors = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Manage Doctors</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include_once('admin_nav.php'); ?>

<div class="container mt-4">
	<h3 class="mb-3">Doctors List</h3>

	<table class="table table-bordered">
		<thead>
			<tr>
				<th>ID</th>
				<th>Doctor</th>
				<th>Specialization</th>
				<th>Phone</th>
				<th>Email</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach($doctors as $d): ?>
				<tr>
					<td><?= $d['id'] ?></td>
					<td><?= htmlspecialchars($d['doctor_name']) ?></td>
					<td><?= htmlspecialchars($d['specialization']) ?></td>
					<td><?= htmlspecialchars($d['phone'] ?? '-') ?></td>
					<td><?= htmlspecialchars($d['email'] ?? '-') ?></td>
					<td><a href="editDoctor.php?id=<?= $d['id'] ?>">Update</a></td>
					<td><a href="deleteDoctor.php?id=<?= $d['id'] ?>" onclick="return confirm('Delete doctor?')">Delete</a></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
</body>
</html>
