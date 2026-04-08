<?php
session_start();
unset($_SESSION["login"]);
unset($_SESSION["level"]);
unset($_SESSION["id"]);
unset($_SESSION['username']);
session_destroy();
header("Location: login.php");
exit;
