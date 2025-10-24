<?php
session_start();

// SỬ DỤNG LẠI TÊN BIẾN GỐC: $username, $_SESSION['user_id'], $_SESSION['role']
$username = $_SESSION['user_id'] ?? null; 

if (!isset($username) || $_SESSION['role'] !== 'giaovien') { 
    // SỬ DỤNG LẠI TÊN FILE GỐC: login.php
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "QLThi");
$stmt = $conn->prepare("SELECT Fullname, Level FROM GiaoVien WHERE Username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
// SỬ DỤNG LẠI TÊN BIẾN GỐC: $user_data
$user_data = $stmt->get_result()->fetch_assoc(); 
$stmt->close();
$conn->close();

// SỬ DỤNG LẠI TÊN BIẾN GỐC: $is_manager
$is_manager = ($user_data['Level'] === 'Manager'); 

if (!$is_manager) {
    // SỬ DỤNG LẠI TÊN CLASS VÀ TÊN FILE GỐC: container, message, error, index_teacher.php
    echo "<div class='container'><div class='message error'>Bạn không có quyền truy cập trang này.</div><p><a href='index_teacher.php'>Quay lại</a></p></div><link rel='stylesheet' href='style.css'>";
    exit();
}
// SỬ DỤNG LẠI TÊN BIẾN GỐC: $fullname
$fullname = $user_data['Fullname']; 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Manager Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container welcome-page">
        
        <div class="welcome-box">
            <h2>MANAGER DASHBOARD</h2>
            <p>Chào mừng <?php echo htmlspecialchars($fullname); ?></p>
            <div class="message success">Bạn có quyền hạn cao nhất trong hệ thống.</div>
        </div>

        <div class="nav-buttons">
            
            <a href="search_student.php" class="btn-primary">
                Search Students
            </a>
            
            <a href="search_teacher.php" class="btn-primary">
                Search Teachers
            </a>
            
            <a href="change_password.php" class="btn-secondary">
                Change Password
            </a>
            
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>
</body>
</html>