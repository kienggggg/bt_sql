<?php
session_start();

// Su dung lai user_id, role, search_results, search_query
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'giaovien') {
    header("Location: login.php");
    exit();
}

$search_results = null;
$search_query = "";

$conn = new mysqli("localhost", "root", "", "QLThi");
if ($conn->connect_error) { die("Lỗi kết nối: " . $conn->connect_error); }

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search_query'])) {
    $search_query = trim($_POST['search_query']);
    $search_param = "%" . $search_query . "%";

    $sql = "
        SELECT 
            GiaoVienID, Username, Fullname, Level, Notes, Password
        FROM 
            GiaoVien
        WHERE 
            GiaoVienID LIKE ? OR Fullname LIKE ?
    ";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $search_param, $search_param);
    $stmt->execute();
    $search_results = $stmt->get_result();
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tra Cứu Thông Tin Giáo Viên</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 1000px;">
        <h2>Tra Cứu Thông Tin Giáo Viên</h2>
        
        <form action="search_teacher.php" method="POST" style="margin-bottom: 30px;">
            <label for="query">Nhập Mã GV / Họ Tên:</label>
            <input type="text" id="query" name="search_query" 
                    value="<?php echo htmlspecialchars($search_query); ?>" required>
            <input type="submit" value="Tìm Kiếm">
        </form>

        <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && $search_results): ?>
            <?php if ($search_results->num_rows > 0): ?>
                <h3>Tìm thấy <?php echo $search_results->num_rows; ?> kết quả:</h3>
                <table class="results-table">
                    <thead>
                        <tr>
                            <th>Mã GV</th>
                            <th>Họ và Tên</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th>Cấp Độ</th>
                            <th>Ghi Chú</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $search_results->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['GiaoVienID']); ?></td>
                                <td><?php echo htmlspecialchars($row['Fullname']); ?></td>
                                <td><?php echo htmlspecialchars($row['Username']); ?></td>
                                <td><?php echo htmlspecialchars($row['Password']); ?></td>
                                <td><?php echo htmlspecialchars($row['Level']); ?></td>
                                <td><?php echo htmlspecialchars($row['Notes']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="message error">Không tìm thấy giáo viên nào khớp với từ khóa "<?php echo htmlspecialchars($search_query); ?>".</div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="action-links" style="margin-top: 20px;">
            <a href="index_teacher.php">Về Trang Chủ Giáo Viên</a>
        </div>
    </div>
</body>
</html>