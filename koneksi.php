<?php
$conn = mysqli_connect("localhost", "root", "", "login_multi_user");

if (!$conn) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}
