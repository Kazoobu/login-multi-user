<?php
session_start();
require 'koneksi.php';
if (isset($_SESSION["login"])) {
    if ($_SESSION['level'] === "admin" && basename($_SERVER['PHP_SELF']) !== "index.php") {
        header("Location: index.php");
        exit;
    } elseif ($_SESSION['level'] === "anggota" && basename($_SERVER['PHP_SELF']) !== "anggota.php") {
        header("Location: anggota.php");
        exit;
    }
}

if (isset($_POST["login"])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $result = mysqli_query($conn, "SELECT * FROM anggota WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if ($password === $row["password"]) {
            // Login berhasil
            $_SESSION["login"] = true;
            $_SESSION["level"] = $row["level"];
            $_SESSION["id"] = $row["id"];
            $_SESSION['username'] = $row['username'];

            // Redirect sesuai level
            if ($row["level"] === "admin") {
                header("Location: admin.php");
            } else {
                header("Location: user.php");
            }
            exit;
        }
    }

    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-wrapper">
        <div class="card">
            <h1>Login</h1>
            <p>Silakan masuk menggunakan akun Anda.</p>

            <?php if (isset($error)) : ?>
                <div class="alert">Username atau password salah.</div>
            <?php endif; ?>

            <form action="" method="post" class="form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" autocomplete="off" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required>
                </div>

                <button type="submit" name="login">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
