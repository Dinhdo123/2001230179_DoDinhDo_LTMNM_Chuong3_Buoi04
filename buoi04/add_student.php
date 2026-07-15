<form method="post">
    <label>Họ tên:</label> <input type="text" name="name" required><br>
    <label>Email:</label> <input type="email" name="email" required><br>
    <label>SĐT:</label> <input type="text" name="phone"><br>
    <label>Ngày sinh:</label> <input type="date" name="birthday"><br>
    <button type="submit">Thêm</button>
</form>

<?php
require 'connect.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO students (name, email, phone, birthday) VALUES
(?, ?, ?, ?)");

    $birthday = isset($_POST['birthday']) && $_POST['birthday'] !== '' ? $_POST['birthday'] : null;

    $stmt->execute([
        $_POST['name'],
        $_POST['email'],
        $_POST['phone'],
        $birthday
    ]);
    echo "Thêm thành công!";
}
?>
