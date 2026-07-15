<?php
$dsn = "mysql:host=localhost;dbname=labdb;charset=utf8";
$username = "root";
$password = "";
try {
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Auto-migration: add birthday column if it doesn't exist
    $checkSql = "SELECT COUNT(*)
                 FROM INFORMATION_SCHEMA.COLUMNS
                 WHERE TABLE_SCHEMA = 'labdb'
                   AND TABLE_NAME = 'students'
                   AND COLUMN_NAME = 'birthday'";
    $stmt = $conn->query($checkSql);
    $exists = (int) $stmt->fetchColumn();

    if ($exists === 0) {
        $conn->exec("ALTER TABLE students ADD birthday DATE NULL");
    }

    // Comment this line if you don't want output on each page load
    echo "Kết nối thành công!";
} catch (PDOException $e) {
    echo "Kết nối thất bại: " . $e->getMessage();
}
?>
