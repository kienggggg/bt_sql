<?php
//Bài 6
session_start();
$conn = new mysqli("localhost", "root", "", "QLThi");
if ($conn->connect_error) { die("Lỗi kết nối: " . $conn->connect_error); }

// Su dung lai user_id, role, result
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'sinhvien') { header("Location: login.php"); exit(); }
$sinhvien_username = $_SESSION['user_id']; 

$sql = "
    SELECT T2.Subject, T2.Datetest, T2.Class, T1.Mark, T1.Fullname, T1.SinhVienID
    FROM SinhVien AS T1
    INNER JOIN SVThi AS T2 ON T1.SinhVienID = T2.SinhVienID 
    WHERE T1.Username = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $sinhvien_username);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 6: Xem Kết Quả Thi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 800px;">
        <?php if ($result->num_rows > 0): ?>
            <?php $result->data_seek(0); $first_row = $result->fetch_assoc(); ?>
            <h2>Kết Quả Thi Của Sinh Viên: **<?php echo htmlspecialchars($first_row['Fullname']); ?>**</h2>
            
            <table class="results-table">
                <thead>
                    <tr><th>Môn Học</th><th>Lớp</th><th>Ngày Thi</th><th>Điểm (Mark)</th><th>Trạng Thái</th></tr>
                </thead>
                <tbody>
                    <?php 
                    $result->data_seek(0);
                    while ($row = $result->fetch_assoc()): 
                        $mark = is_numeric($row['Mark']) ? (float)$row['Mark'] : null;
                        // Su dung lai class pass/fail
                        $status_class = ($mark !== null && $mark >= 5.0) ? 'pass' : 'fail';
                        $status_text = ($mark !== null) ? (($mark >= 5.0) ? 'Đạt' : 'Trượt/Học lại') : 'Chưa có điểm';
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['Subject']); ?></td>
                            <td><?php echo htmlspecialchars($row['Class']); ?></td>
                            <td><?php echo htmlspecialchars($row['Datetest']); ?></td>
                            <td class="<?php echo $status_class; ?>"><?php echo htmlspecialchars($row['Mark']); ?></td>
                            <td class="<?php echo $status_class; ?>"><?php echo $status_text; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <h2>Chào mừng <?php echo htmlspecialchars($sinhvien_username); ?></h2>
            <p style="text-align: center;">Hiện tại, bạn chưa có dữ liệu đăng ký thi hoặc kết quả nào để hiển thị.</p>
        <?php endif; ?>
        
        <div class="action-links">
            <a href="index_student.php">Về Trang Chủ</a> | <a href="change_password.php">Đổi Mật Khẩu</a> | <a href="logout.php">Đăng Xuất</a>
        </div>
    </div>
</body>
</html>