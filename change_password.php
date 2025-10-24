<?php
//Bài 5
session_start();

// SỬ DỤNG LẠI TÊN BIẾN GỐC: user_id, role
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) { 
    // SỬ DỤNG LẠI ĐƯỜNG DẪN GỐC: login.php
    header("Location: login.php"); 
    exit(); 
}

$username = $_SESSION['user_id']; // Khôi phục lại $username
$role = $_SESSION['role']; // Khôi phục lại $role
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bài 5: Change Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Change Password</h2>
        <p>Account: **<?php echo htmlspecialchars($username); ?>** (Role: **<?php echo ucfirst($role); ?>**)</p>
        
        <form id="change-password-form" action="handle_change_password.php" method="POST">
            
            <input type="hidden" name="role" value="<?php echo htmlspecialchars($role); ?>">
            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($username); ?>">
            
            <label for="current_password">Current Password:</label>
            <input type="password" id="current_password" name="current_password" required>

            <label for="new_password">New Password:</label>
            <input type="password" id="new_password" name="new_password" required>

            <label for="confirm_password">Confirm New Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>

            <input type="submit" value="Change Password">
        </form>
        
        <div class="action-links">
            <a href="<?php echo $role == 'sinhvien' ? 'index_student.php' : 'index_teacher.php'; ?>">Back to Home</a>
        </div>
    </div>
    <script src="scripts.js"></script>
</body>
</html>