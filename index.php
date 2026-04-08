<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["level"] === "admin") {
    header("Location: admin.php");
} else {
    header("Location: user.php");
}
exit;
