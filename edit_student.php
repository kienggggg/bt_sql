<?php

session_start();

// SỬ DỤNG LẠI TÊN BIẾN GỐC: user_id, role, login.php
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'giaovien') { 
    header("Location: login.php"); 
    exit(); 
}

$conn = new mysqli("localhost", "root", "", "QLThi");
$message = ""; // Khôi phục $message
$student_data = []; // Khôi phục $student_data
$is_editing = false; // Khôi phục $is_editing
$teacher_username = $_SESSION['user_id']; // Khôi phục $teacher_username

// Khôi phục $user_data và $is_manager
$user_data = $conn->query("SELECT Level FROM GiaoVien WHERE Username = '$teacher_username'")->fetch_assoc(); 
$is_manager = ($user_data['Level'] === 'Manager');

if (isset($_GET['id']) && $_GET['id'] !== 'new') {
    $is_editing = true;
    $student_id = $_GET['id']; // Khôi phục $student_id
    
    $stmt = $conn->prepare("SELECT * FROM SinhVien WHERE SinhVienID = ?");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $result = $stmt->get_result(); // Khôi phục $result
    $student_data = $result->fetch_assoc(); // Khôi phục $student_data
    
    if (!$student_data) { 
        // Khôi phục class message, error
        $message = "<div class='message error'>Sinh viên not found.</div>"; 
        $is_editing = false; 
    }
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Khôi phục tên biến POST
    $new_sv_id = trim($_POST['student_id']); 
    $new_username = trim($_POST['username']); 
    $new_fullname = trim($_POST['fullname']); 
    $new_password = $_POST['password']; 
    $new_mark = trim($_POST['mark']); 

    if (!$is_editing) {
        $check_stmt = $conn->prepare("SELECT SinhVienID FROM SinhVien WHERE SinhVienID = ? OR Username = ?"); 
        $check_stmt->bind_param("ss", $new_sv_id, $new_username);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        $check_stmt->close();

        if ($check_result->num_rows > 0) {
            $message = "<div class='message error'>Error: Student ID or Username already exists.</div>";
        } else {
            $sql = "INSERT INTO SinhVien (SinhVienID, Username, Password, Fullname, Mark) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssss", $new_sv_id, $new_username, $new_password, $new_fullname, $new_mark);
            
            if ($stmt->execute()) {
                // Khôi phục class success và đường dẫn search_student.php
                $message = "<div class='message success'>New Student added successfully!</div>";
                header("Location: search_student.php"); exit();
            } else { 
                $message = "<div class='message error'>Error adding student: " . $stmt->error . "</div>"; 
            }
            $stmt->close();
        }
    } 
    else {
        // Cập nhật
        if ($is_manager) {
            $sql = "UPDATE SinhVien SET Username=?, Password=?, Fullname=?, Mark=?, SinhVienID=? WHERE SinhVienID=?";
            $stmt = $conn->prepare($sql);
            // Cập nhật ràng buộc tham số
            $stmt->bind_param("ssssss", $new_username, $new_password, $new_fullname, $new_mark, $new_sv_id, $student_id);
        } else {
            $sql = "UPDATE SinhVien SET Password=?, Fullname=?, Mark=? WHERE SinhVienID=?";
            $stmt = $conn->prepare($sql);
            // Cập nhật ràng buộc tham số
            $stmt->bind_param("ssss", $new_password, $new_fullname, $new_mark, $student_id);
        }
        
        if ($stmt->execute()) {
            $message = "<div class='message success'>Information updated successfully!</div>";
            $student_id = $new_sv_id; // Cập nhật ID nếu được phép
            header("Location: search_student.php"); exit();
        } else { 
            $message = "<div class='message error'>Error updating information: " . $stmt->error . "</div>"; 
        }
        $stmt->close();
    }

    if ($is_editing) {
        $stmt = $conn->prepare("SELECT * FROM SinhVien WHERE SinhVienID = ?");
        $stmt->bind_param("s", $student_id);
        $stmt->execute();
        $student_data = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo $is_editing ? 'Edit' : 'Add New'; ?> Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2><?php echo $is_editing ? 'EDIT STUDENT INFORMATION' : 'ADD NEW STUDENT'; ?></h2>
        <?php echo $message; ?>

        <form method="POST" class="edit-form">
            
            <label for="student_id">Student ID (ID):</label>
            <input type="text" id="student_id" name="student_id" 
                    value="<?php echo htmlspecialchars($student_data['SinhVienID'] ?? ''); ?>" 
                    <?php echo $is_editing && !$is_manager ? 'readonly' : 'required'; ?>>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" 
                    value="<?php echo htmlspecialchars($student_data['Username'] ?? ''); ?>" 
                    <?php echo $is_editing && !$is_manager ? 'readonly' : 'required'; ?>>

            <label for="fullname">Full Name:</label>
            <input type="text" id="fullname" name="fullname" 
                    value="<?php echo htmlspecialchars($student_data['Fullname'] ?? ''); ?>" required>
            
            <label for="password">Password:</label>
            <input type="text" id="password" name="password" 
                    value="<?php echo htmlspecialchars($student_data['Password'] ?? ''); ?>" required>

            <label for="mark">Mark:</label>
            <input type="text" id="mark" name="mark" 
                    value="<?php echo htmlspecialchars($student_data['Mark'] ?? '0.0'); ?>">

            <input type="submit" value="<?php echo $is_editing ? 'UPDATE' : 'ADD NEW'; ?>">
        </form>

        <div class="action-links">
            <a href="search_student.php">Back to Search</a>
        </div>
    </div>
</body>
</html>