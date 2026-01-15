<?php
include "db_connect_pdo.php";
$users = $conn->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>รายชื่อผู้ใช้</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h3 class="mb-3">📋 รายชื่อผู้ใช้</h3>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>ID</th>
    <th>ชื่อ</th>
    <th>เพศ</th>
    <th>โทรศัพท์</th>
    <th>Email</th>
    <th>วันเกิด</th>
</tr>
</thead>
<tbody>
<?php foreach ($users as $u): ?>
<tr>
    <td><?= $u['id'] ?></td>
    <td><?= htmlspecialchars($u['name']) ?></td>
    <td><?= $u['sex'] ?></td>
    <td><?= $u['phone'] ?></td>
    <td><?= $u['email'] ?></td>
    <td><?= $u['birthday'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</div>
</body>
</html>
