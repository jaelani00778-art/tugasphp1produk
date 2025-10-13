<?php
session_start();

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['username'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password harus diisi.';
    } else {
        // Untuk demo: terima semua credential non-kosong
        $_SESSION['username'] = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login sederhana</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f7f7f7; }
        .card { width:340px; margin:80px auto; padding:18px; background:#fff; box-shadow:0 2px 8px rgba(0,0,0,0.08); }
        .error { color:#b00020; }
        input[type=text], input[type=password] { width:100%; padding:8px; box-sizing:border-box; margin-top:6px; }
        button { margin-top:12px; padding:10px; width:100%; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Login</h2>
        <?php if ($error) echo '<div class="error">' . htmlspecialchars($error) . '</div>'; ?>
        <form method="post" action="">
            <label>Username
                <input type="text" name="username" required>
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <button type="submit">Login</button>
        </form>
        <p style="margin-top:10px; font-size:90%">Catatan: Demo menerima credential apa saja (selama tidak kosong).</p>
    </div>
</body>
</html>
