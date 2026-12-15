<?php
session_start();
include '../config/koneksi.php';

if (isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $input = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    if (filter_var($input, FILTER_VALIDATE_EMAIL)) {
        $query = "SELECT * FROM admin WHERE username = '$input'";
    } else {
        $query = "SELECT * FROM admin WHERE username = '$input'";
    }

    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['admin'] = $row['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Password Salah !";
        }
    } else {
        $error = "Username tidak ada";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Ruang Muslimah</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Ruang Muslimah - Admin</h1>
        <nav>
            <a href="../index.php">Kembali ke Web</a>
        </nav>
    </header>

    <div class="container">
        <div class="form-box">
            <h2 class="section-title">Login Admin</h2>
            <?php if ($error != "") : ?>
                <div class="alert"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" name="login" class="btn" style="width: 100%;">Login</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2026 Ruang Muslimah - UAS Pemrograman Web Dasar</p>
    </footer>
</body>
</html>