<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
	header('Location: loginform.php');
	exit;
}
$user = isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin';
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Admin</title>
	<style>
		body { font-family: Arial, sans-serif; background:#114b5f; color:#fff; }
		.wrap { max-width:800px; margin:40px auto; padding:18px; background:rgba(255,255,255,0.04); border-radius:6px; }
		a.logout { color:#ffcc00; }
	</style>
</head>
<body>
	<div class="wrap">
		<h1>Halo, <?php echo htmlspecialchars($user); ?> (Admin)</h1>
		<p>Selamat datang di halaman Admin.</p>
		<p><a class="logout" href="logout_to_loginform.php">Logout</a></p>
	</div>
</body>
</html>
