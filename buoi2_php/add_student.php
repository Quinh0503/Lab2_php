<?php include 'db_connect.php'; ?>

<form method="POST">
    <input type="text" name="fullname" placeholder="Họ tên" required><br>
    <input type="text" name="student_code" placeholder="Mã sinh viên" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <button type="submit" name="btn_add">Thêm mới</button>
</form>

<?php
if (isset($_POST['btn_add'])) {
    $fullname = $_POST['fullname'];
    $student_code = $_POST['student_code'];
    $email = $_POST['email'];

    // Câu lệnh chuẩn bị
    $sql = "INSERT INTO students (fullname, student_code, email) VALUES (:fullname, :student_code, :email)";
    $stmt = $conn->prepare($sql);
    
    // Thực thi
    $stmt->execute([
        ':fullname' => $fullname,
        ':student_code' => $student_code,
        ':email' => $email
    ]);

    echo "Thêm sinh viên thành công!";
}
?>