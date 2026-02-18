<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Clinic System - Login</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width:520px;">
	<h3 class="mb-3">Login</h3>

	<form action="loginLogic.php" method="POST" class="card p-4">
		<div class="mb-3">
			<label class="form-label">Username</label>
			<input type="text" name="username" class="form-control" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Password</label>
			<input type="password" name="password" class="form-control" required>
		</div>
		<button type="submit" name="submit" class="btn btn-primary w-100">Sign in</button>
	</form>

	<div class="mt-3">
		No account? <a href="index.php">Register</a>
	</div>
</div>
</body>
</html>
