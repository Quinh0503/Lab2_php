<?php
// 1. Kết nối DB
require_once 'db_connect.php';

try {
    // 2. Viết câu lệnh SELECT
    $sql = "SELECT id, fullname, student_code, email FROM students";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    // 3. Lấy dữ liệu về mảng (Quan trọng: FETCH_ASSOC)
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi truy vấn: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; }
        tr:hover { background-color: #f9f9f9; }
        .btn { text-decoration: none; padding: 5px 10px; border-radius: 3px; color: white; }
        .btn-edit { background-color: #ffc107; color: black; }
        .btn-delete { background-color: #dc3545; }
    </style>
</head>
<body>

    <h2>Danh sách sinh viên</h2>
    <a href="add_student.php">+ Thêm sinh viên mới</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Mã SV</th>
                <th>Email</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($students) > 0): ?>
                <?php foreach ($students as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['id']) ?></td>
                    <td><?= htmlspecialchars($s['fullname']) ?></td>
                    <td><?= htmlspecialchars($s['student_code']) ?></td>
                    <td><?= htmlspecialchars($s['email']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-edit">Sửa</a>
                        <a href="delete.php?id=<?= $s['id'] ?>" 
                           class="btn btn-delete" 
                           onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Chưa có dữ liệu sinh viên nào.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>