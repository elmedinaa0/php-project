<?php
session_start();
include_once('config.php');

if(empty($_SESSION['username']) || $_SESSION['is_admin'] !== 'true'){
	die("Access denied.");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if($id <= 0) die("Invalid user.");

$sql = "SELECT * FROM users WHERE id=:id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();
$user = $stmt->fetch();

if(!$user) die("User not found.");
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>Edit User</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width:650px;">
	<h3>Edit User</h3>

	<form action="updateUser.php" method="POST" class="card p-4">
		<input type="hidden" name="id" value="<?= $user['id'] ?>">

		<div class="mb-3">
			<label class="form-label">Name</label>
			<input type="text" name="emri" class="form-control" value="<?= htmlspecialchars($user['emri']) ?>" required>
		</div>

		<div class="mb-3">
			<label class="form-label">Username</label>
			<input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
		</div>

		<div class="mb-3">
			<label class="form-label">Email</label>
			<input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
		</div>

		<button type="submit" name="submit" class="btn btn-primary">Save</button>
		<a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
	</form>
</div>
</body>
</html>
