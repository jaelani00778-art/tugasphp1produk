<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'superadmin') {
	header('Location: loginform.php');
	exit;
}
$user = isset($_SESSION['username']) ? $_SESSION['username'] : 'Superadmin';
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Superadmin</title>
	<style>
		body { font-family: Arial, sans-serif; background:#0b3d91; color:#fff; }
		.wrap { max-width:900px; margin:40px auto; padding:20px; background:rgba(255,255,255,0.06); border-radius:6px; }
		a.logout { color:#ffd700; }
	</style>
</head>
<body>
	<div class="wrap">
		<h1>Halo, <?php echo htmlspecialchars($user); ?> (Superadmin)</h1>
		<p>Selamat datang di halaman Superadmin.</p>
		<p><a class="logout" href="logout_to_loginform.php">Logout</a></p>
	</div>
</body>
</html>
