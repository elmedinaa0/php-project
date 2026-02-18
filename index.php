<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Clinic System - Register</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width:540px;">
	<h3 class="mb-3">Create Patient Account</h3>

	<form action="register.php" method="POST" class="card p-4">
		<div class="mb-3">
			<label class="form-label">Full Name</label>
			<input type="text" name="emri" class="form-control" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Username</label>
			<input type="text" name="username" class="form-control" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Email</label>
			<input type="email" name="email" class="form-control" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Password</label>
			<input type="password" name="password" class="form-control" required>
		</div>
		<div class="mb-3">
			<label class="form-label">Confirm Password</label>
			<input type="password" name="confirm_password" class="form-control" required>
		</div>

		<button type="submit" name="submit" class="btn btn-primary w-100">Sign up</button>
	</form>

	<div class="mt-3">
		Already have an account? <a href="login.php">Login</a>
	</div>
</div>
</body>
</html>
