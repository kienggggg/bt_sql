<?php
session_start();
// Khôi phục tên biến gốc: user_id, role, login.php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'giaovien') {
    header("Location: login.php");
    exit();
}

// Khôi phục tên biến gốc: $teacher_username
$teacher_username = $_SESSION['user_id'];

$conn = new mysqli("localhost", "root", "", "QLThi");
if ($conn->connect_error) { die("Lỗi kết nối: " . $conn->connect_error); }

$stmt = $conn->prepare("SELECT Fullname, Level FROM GiaoVien WHERE Username = ?");
$stmt->bind_param("s", $teacher_username);
$stmt->execute();
// Khôi phục tên biến gốc: $user_data
$user_data = $stmt->get_result()->fetch_assoc(); 

// Khôi phục tên biến gốc: $is_manager
$is_manager = ($user_data['Level'] === 'Manager'); 

$stmt->close();
$conn->close();

if ($is_manager) {
    // Khôi phục đường dẫn gốc: manager_dashboard.php
    header("Location: admin_dashboard.php");
    exit();
}

// Khôi phục tên biến gốc: $fullname
$fullname = $user_data['Fullname'] ?? $teacher_username;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Teacher Home Page - QL Thi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container welcome-page">
        
        <div class="welcome-box">
            <h2>Welcome, <?php echo htmlspecialchars($fullname); ?>!</h2>
            <p>Role: **Teacher**</p>
        </div>

        <div class="nav-buttons">
            
            <a href="search_student.php" class="btn-primary">
                Search Student Information
            </a>
            
            <a href="view_teacher_info.php" class="btn-secondary">
                View Personal Info
            </a>
            
            <a href="change_password.php" class="btn-secondary">
                Change Password
            </a>
            
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>
</body>
</html>