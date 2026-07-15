<?php
require 'connect.php';

$sortBy = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'name';
$dir = isset($_GET['dir']) ? strtolower($_GET['dir']) : 'asc';

$allowedSort = ['name', 'email'];
if (!in_array($sortBy, $allowedSort, true)) {
    $sortBy = 'name';
}

$allowedDir = ['asc', 'desc'];
if (!in_array($dir, $allowedDir, true)) {
    $dir = 'asc';
}

$orderBy = ($sortBy === 'name')
    ? "name $dir, email $dir"
    : "email $dir, name $dir";

$sql = "SELECT * FROM students ORDER BY $orderBy";
$stmt = $conn->query($sql);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

$nextDir = ($dir === 'asc') ? 'desc' : 'asc';
?>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th><a href="?sort_by=name&dir=<?= $nextDir ?>">Họ tên</a></th>
        <th><a href="?sort_by=email&dir=<?= $nextDir ?>">Email</a></th>
        <th>SĐT</th>
        <th>Ngày sinh</th>
        <th>Hành động</th>
    </tr>


    <?php foreach ($students as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['birthday'] ?? '') ?></td>
            <td>
                <a href="delete_student.php?id=<?= urlencode($row['id']) ?>" onclick="return confirm('Xóa sinh viên?');">Xóa</a>
                |
                <a href="edit_student.php?id=<?= urlencode($row['id']) ?>">Sửa</a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>



