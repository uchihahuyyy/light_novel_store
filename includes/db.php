<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "light_novel_store";

$conn = mysqli_connect($host, $user, $password, $dbname);

// Kiểm tra kết nối
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}
?>
