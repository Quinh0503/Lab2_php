<?php
$host = 'localhost';
$dbname = 'buoi2_php';
$username = 'root';
$password = ''; // Mặc định của XAMPP là rỗng

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Thiết lập chế độ báo lỗi
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Hiển thị thông báo thân thiện
    die("Hệ thống đang bảo trì, vui lòng quay lại sau.");
    // Để debug, bạn có thể dùng: echo "Lỗi: " . $e->getMessage();
}
?>