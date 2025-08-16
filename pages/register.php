<?php
session_start();
include('../includes/db.php');

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Lấy và làm sạch dữ liệu
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Kiểm tra nhập đầy đủ
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error = "Vui lòng nhập đầy đủ thông tin.";
    } elseif ($password !== $confirm_password) {
        $error = "Mật khẩu xác nhận không khớp.";
    } else {
        // Kiểm tra username đã tồn tại
        $check_query = "SELECT * FROM users WHERE username='$username'";
        $check_result = mysqli_query($conn, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            $error = "Tên đăng nhập đã tồn tại.";
        } else {
            // Lưu mật khẩu đơn giản (có thể nâng cấp dùng password_hash)
            $insert_query = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
            if (mysqli_query($conn, $insert_query)) {
                $success = "Đăng ký thành công! Vui lòng đăng nhập.";
                header("Refresh: 2; URL=login.php");
            } else {
                $error = "Lỗi khi đăng ký: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>
    <link rel="stylesheet" href="../css/register.css">
</head>
<body>

<?php include('../includes/header.php'); ?>

<div class="login-container">
    <h2>Đăng ký tài khoản</h2>
    <form method="POST" action="">
        <label for="username">Tên đăng nhập:</label>
        <input type="text" id="username" name="username" required><br>

        <label for="password">Mật khẩu:</label>
        <input type="password" id="password" name="password" required><br>

        <label for="confirm_password">Xác nhận mật khẩu:</label>
        <input type="password" id="confirm_password" name="confirm_password" required><br>

        <button type="submit">Đăng ký</button>
    </form>

    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <?php if (!empty($success)) echo "<p style='color:green;'>$success</p>"; ?>
</div>

<?php include('../includes/footer.php'); ?>

</body>
</html>
