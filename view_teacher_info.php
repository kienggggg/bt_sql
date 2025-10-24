<?php
//Bài 7
session_start();
$conn = new mysqli("localhost", "root", "", "QLThi");
if ($conn->connect_error) { die("Lỗi kết nối: " . $conn->connect_error); }

// Su dung lai user_id, role, result, teacher_info
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'giaovien') { header("Location: login.php"); exit(); }
$teacher_username = $_SESSION['user_id']; 

$sql = "SELECT GiaoVienID, Fullname, Username, Level, Notes FROM GiaoVien WHERE Username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $teacher_username);
$stmt->execute();
$result = $stmt->get_result();
$teacher_info = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 7: Xem Thông Tin Giáo Viên</title>
    <link rel="stylesheet" href="style.css">
    <style> .info-label { font-weight: bold; width: 150px; } </style>
</head>
<body>
    <div class="container">
        <h2>Thông Tin Cá Nhân Giáo Viên</h2>
        
        <?php if ($teacher_info): ?>
            <h3>Xin chào, <?php echo htmlspecialchars($teacher_info['Fullname']); ?>!</h3>
            <table class="info-table" style="width: 100%; margin-top: 15px;">
                <tr><td class="info-label">Mã Giáo Viên (ID):</td><td><?php echo htmlspecialchars($teacher_info['GiaoVienID']); ?></td></tr>
                <tr><td class="info-label">Tên Đăng Nhập:</td><td><?php echo htmlspecialchars($teacher_info['Username']); ?></td></tr>
                <tr><td class="info-label">Cấp Độ:</td><td><?php echo htmlspecialchars($teacher_info['Level']); ?></td></tr>
                <tr><td class="info-label">Ghi Chú:</td><td><?php echo nl2br(htmlspecialchars($teacher_info['Notes'])); ?></td></tr>
            </table>
        <?php else: ?>
            <p style="text-align: center; color: red;">Không tìm thấy thông tin của giáo viên này trong hệ thống.</p>
        <?php endif; ?>
        
        <div class="action-links">
            <a href="index_teacher.php">Về Trang Chủ</a> | <a href="change_password.php">Đổi Mật Khẩu</a> | <a href="logout.php">Đăng Xuất</a>
        </div>
    </div>
</body>
</html>