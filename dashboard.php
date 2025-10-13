<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['username'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background:#eef2f7; }
        .wrap { max-width:800px; margin:40px auto; padding:20px; background:#fff; border-radius:6px; box-shadow:0 1px 6px rgba(0,0,0,0.06); }
    </style>
</head>
<body>
    <div class="wrap">
        <h1>Selamat datang, <?php echo htmlspecialchars($user); ?>!</h1>
        <p>Anda telah login. <a href="logout_to_dashboard.php">Logout</a></p>
    </div>
</body>
</html>
