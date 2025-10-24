<?php
session_start();

// Khôi phục tên biến gốc: user_id, role, login.php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'sinhvien') {
    header("Location: login.php");
    exit();
}

// Khôi phục tên biến gốc: $username
$username = $_SESSION['user_id'];

$conn = new mysqli("localhost", "root", "", "QLThi");
if ($conn->connect_error) { die("Lỗi kết nối: " . $conn->connect_error); }

$stmt = $conn->prepare("SELECT Fullname FROM SinhVien WHERE Username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
// Khôi phục tên biến gốc: $fullname
$fullname = $result->fetch_assoc()['Fullname'] ?? $username; 

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Student Home Page - QL Thi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container welcome-page">
        
        <div class="welcome-box">
            <h2>Welcome, <?php echo htmlspecialchars($fullname); ?>!</h2>
            <p>Role: Student</p>
        </div>

        <div class="nav-buttons">
            
            <a href="view_results.php" class="btn-primary">
                View Exam Results
            </a>
            
            <a href="change_password.php" class="btn-secondary">
                Change Password
            </a>
            
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </div>
</body>
</html>