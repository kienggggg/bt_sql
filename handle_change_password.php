<?php
//Bài 5
session_start();

// Su dung lai user_id, role
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SERVER["REQUEST_METHOD"] != "POST") { header("Location: login.php"); exit(); }

$conn = new mysqli("localhost", "root", "", "QLThi");
if ($conn->connect_error) { die("Lỗi kết nối: " . $conn->connect_error); }

$user_id = $_SESSION['user_id'];
// Su dung lai current_password, new_password, confirm_password, role (POST)
$role = $_POST['role'];
$current_pass = $_POST['current_password'];
$new_pass = $_POST['new_password'];
$confirm_pass = $_POST['confirm_password'];

$table_name = ($role == 'sinhvien') ? 'SinhVien' : 'GiaoVien';

if ($new_pass !== $confirm_pass) {
    // Su dung lai class container va message error
    die("<div class='container'><div class='message error'>Lỗi: Mật khẩu mới và Xác nhận không khớp.</div><p><a href='change_password.php'>Quay lại</a></p></div><link rel='stylesheet' href='style.css'>");
}

$stmt = $conn->prepare("SELECT Password FROM " . $table_name . " WHERE Username = ?");
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();
$stmt->close();

if (!$user_data || $user_data['Password'] !== $current_pass) { 
    // Su dung lai class container va message error
    die("<div class='container'><div class='message error'>Lỗi: Mật khẩu cũ không chính xác.</div><p><a href='change_password.php'>Quay lại</a></p></div><link rel='stylesheet' href='style.css'>");
}

$update_stmt = $conn->prepare("UPDATE " . $table_name . " SET Password = ? WHERE Username = ?");
$update_stmt->bind_param("ss", $new_pass, $user_id); 
$redirect_url = ($role == 'sinhvien') ? 'index_student.php' : 'index_teacher.php';

if ($update_stmt->execute()) {
    // Su dung lai class container va message success
    echo "<div class='container'><div class='message success'>**Thay đổi mật khẩu thành công!**</div><p><a href='$redirect_url'>Về trang chủ</a></p></div><link rel='stylesheet' href='style.css'>";
} else {
    // Su dung lai class container va message error
    echo "<div class='container'><div class='message error'>Lỗi khi cập nhật mật khẩu: " . $update_stmt->error . "</div><p><a href='change_password.php'>Quay lại</a></p></div><link rel='stylesheet' href='style.css'>";
}
$update_stmt->close();
$conn->close();
?>