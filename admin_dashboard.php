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

$sql = "SELECT * FROM users ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->execute();
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Clinic System - Admin Dashboard</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
	<?php include_once('admin_nav.php'); ?>



<div class="container mt-4">
	<h3 class="mb-3">Users</h3>

	<table class="table table-bordered">
		<thead>
			<tr>
				<th>ID</th>
				<th>Name</th>
				<th>Username</th>
				<th>Email</th>
				<th>Admin</th>
				<th>Edit</th>
				<th>Delete</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach($users as $u): ?>
				<tr>
					<td><?= $u['id'] ?></td>
					<td><?= htmlspecialchars($u['emri']) ?></td>
					<td><?= htmlspecialchars($u['username']) ?></td>
					<td><?= htmlspecialchars($u['email']) ?></td>
					<td><?= htmlspecialchars($u['is_admin']) ?></td>
					<td><a href="editUser.php?id=<?= $u['id'] ?>">Update</a></td>
					<td><a href="deleteUser.php?id=<?= $u['id'] ?>" onclick="return confirm('Delete this user?')">Delete</a></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
</body>
</html>
