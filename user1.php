<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
	header('Location: loginform.php');
	exit;
}
$user = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>User</title>
	<style>
		body { font-family: Arial, sans-serif; background:#f0f4c3; color:#333; }
		.wrap { max-width:700px; margin:40px auto; padding:16px; background:#fff; border-radius:6px; box-shadow:0 1px 6px rgba(0,0,0,0.08); }
		a.logout { color:#d32f2f; }
	</style>
</head>
<body>
	<div class="wrap">
		<h1>Halo, <?php echo htmlspecialchars($user); ?> (User)</h1>
		<p>Selamat datang di halaman User.</p>
		<p><a class="logout" href="logout_to_loginform.php">Logout</a></p>
	</div>
</body>
</html>
