<?php 
//Bài 4
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 4: Đăng Ký Sinh Viên</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Đăng Ký Tài Khoản Sinh Viên</h2>
        <form action="handle_register.php" method="POST">
            <label for="id">Mã Sinh Viên (SinhVienID):</label>
            <input type="text" id="id" name="sinhvien_id" maxlength="25" required>
            <label for="user">Tên Đăng Nhập (Username):</label>
            <input type="text" id="user" name="username" maxlength="25" required>
            <label for="pass">Mật Khẩu (Password):</label>
            <input type="password" id="pass" name="password" maxlength="50" required>
            <label for="fullname">Họ và Tên (Fullname):</label>
            <input type="text" id="fullname" name="fullname" maxlength="100" required>
            <input type="submit" value="Đăng Ký">
        </form>
        <div class="action-links">
            <a href="login.php">Quay lại Đăng nhập</a>
        </div>
    </div>
</body>
</html>