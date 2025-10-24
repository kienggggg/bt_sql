<?php
//Bài 4
$conn = new mysqli("localhost", "root", "", "QLThi");
if ($conn->connect_error) { die("Lỗi kết nối: " . $conn->connect_error); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Su dung lai cac bien POST va bien noi bo goc
    $sv_id = trim($_POST['sinhvien_id']);
    $user = trim($_POST['username']);
    $pass = $_POST['password']; 
    $fullname = trim($_POST['fullname']);

    $check_stmt = $conn->prepare("SELECT SinhVienID FROM SinhVien WHERE SinhVienID = ? OR Username = ?");
    $check_stmt->bind_param("ss", $sv_id, $user);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    $check_stmt->close();

    if ($check_result->num_rows > 0) {
        // Su dung lai class container va message error
        echo "<div class='container'><div class='message error'>Lỗi: Mã Sinh Viên hoặc Username đã tồn tại.</div><p><a href='register.php'>Quay lại</a></p></div>";
    } else {
        $sql = "INSERT INTO SinhVien (SinhVienID, Username, Password, Fullname) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $sv_id, $user, $pass, $fullname);

        if ($stmt->execute()) {
            // Su dung lai class container va message success
            echo "<div class='container'><div class='message success'>Đăng ký thành công!</div><p><a href='login.php'>Đăng nhập ngay</a></p></div>";
        } else {
            // Su dung lai class container va message error
            echo "<div class='container'><div class='message error'>Lỗi khi đăng ký: " . $stmt->error . "</div><p><a href='register.php'>Quay lại</a></p></div>";
        }
        $stmt->close();
    }
    $conn->close();
} else {
    header("Location: register.php");
}
?>
<link rel="stylesheet" href="style.css">