<?php
// Khôi phục tên biến gốc
$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "QLThi";

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

if ($conn->connect_error) { 
    die("Database connection error: " . $conn->connect_error); 
}

// Khôi phục tên biến gốc
$display_error_message = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Khôi phục tên biến POST gốc
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Khôi phục tên hàm và biến nội bộ gốc
    function check_login($conn, $username, $password, $table_name, $role) {
        
        $sql_query = "SELECT Username, Password, IsLocked, LoginAttempts FROM " . $table_name . " WHERE Username = ?";
        $stmt = $conn->prepare($sql_query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        if ($result->num_rows == 0) {
            return ["status" => "not_found"]; // Khôi phục tên status
        }
        
        $user_data = $result->fetch_assoc();

        if ($user_data['IsLocked'] == 1) {
            return ["status" => "locked"]; // Khôi phục tên status
        }

        if ($user_data['Password'] === $password) {
            $conn->query("UPDATE " . $table_name . " SET LoginAttempts = 0 WHERE Username = '$username'");
            session_start();
            // Khôi phục SESSION key gốc
            $_SESSION['user_id'] = $username;
            $_SESSION['role'] = $role;
            return ["status" => "success"];

        } else {
            $new_attempt_count = $user_data['LoginAttempts'] + 1;
            
            if ($new_attempt_count > 6) {
                $conn->query("UPDATE " . $table_name . " SET LoginAttempts = $new_attempt_count, IsLocked = 1 WHERE Username = '$username'");
                return ["status" => "failure", "message" => "You have exceeded 6 attempts! Account locked."];
            } else {
                $conn->query("UPDATE " . $table_name . " SET LoginAttempts = $new_attempt_count WHERE Username = '$username'");
                $remaining_attempts = 6 - $new_attempt_count;
                return ["status" => "failure", "message" => "Incorrect password. You have $remaining_attempts attempts remaining."];
            }
        }
    }

    // Khôi phục tên biến gốc
    $sv_result = check_login($conn, $username, $password, 'SinhVien', 'sinhvien');

    if ($sv_result['status'] == "success") {
        // Khôi phục đường dẫn gốc
        header("Location: index_student.php"); 
        exit();
    } elseif ($sv_result['status'] == "not_found") {
        
        $gv_result = check_login($conn, $username, $password, 'GiaoVien', 'giaovien');
        
        if ($gv_result['status'] == "success") {
            // Khôi phục đường dẫn gốc
            header("Location: index_teacher.php"); 
            exit();
        } elseif ($gv_result['status'] == "not_found") {
            $display_error_message = "Username does not exist in the system."; 
        } else {
            $display_error_message = $gv_result['message'] ?? "Teacher account is locked."; 
        }
    } else {
        $display_error_message = $sv_result['message'] ?? "Student account is locked."; 
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Login - Exam Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>System Login</h2>
        <?php if ($display_error_message): ?>
            <div class="message error"><?php echo $display_error_message; ?></div>
        <?php endif; ?>
        
        <form id="login-form" action="login.php" method="POST">
            
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            
            <input type="submit" value="Login">
        </form>
        
        <div class="action-links">
            <p>Don't have an account? <a href="register.php">Register now</a></p>
        </div>
    </div>
</body>
</html>