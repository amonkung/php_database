<?php
include "db_connect_pdo.php";

/* ADD */
if (isset($_POST['add_user'])) {
    $conn->prepare(
        "INSERT INTO users (name, sex, phone, email, birthday)
         VALUES (?,?,?,?,?)"
    )->execute([
        $_POST['name'],
        $_POST['sex'],
        $_POST['phone'],
        $_POST['email'],
        $_POST['birthday']
    ]);
}

/* EDIT */
if (isset($_POST['edit_user'])) {
    $conn->prepare(
        "UPDATE users
         SET name=?, sex=?, phone=?, email=?, birthday=?
         WHERE id=?"
    )->execute([
        $_POST['name'],
        $_POST['sex'],
        $_POST['phone'],
        $_POST['email'],
        $_POST['birthday'],
        $_POST['id']
    ]);
}

/* DELETE */
if (isset($_POST['delete_user'])) {
    $conn->prepare("DELETE FROM users WHERE id=?")
         ->execute([$_POST['id']]);
}

$users = $conn->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>User Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#020617;
    color:#fff;
}
.card{
    background:rgba(255,255,255,.08);
    backdrop-filter:blur(10px);
    border-radius:14px;
}
.table{color:#fff}
.modal-content{
    background:#020617;
    border:1px solid #334155;
}
.form-control,.form-select{
    background:#020617;
    color:#fff;
    border:1px solid #334155;
}
.btn-neon{
    background:linear-gradient(45deg,#00f2ff,#00ff9d);
    border:none;
    font-weight:bold;
}
</style>
</head>

<body>
<div class="container mt-4">

<div class="d-flex justify-content-between mb-3">
<h3>👨‍💻 User Management</h3>
<button class="btn btn-neon" data-bs-toggle="modal" data-bs-target="#addModal">
➕ เพิ่มผู้ใช้
</button>
</div>

<div class="card">
<div class="card-body p-0">
<table class="table table-hover text-center mb-0">
<thead>
<tr>
<th>ID</th><th>ชื่อ</th><th>เพศ</th><th>โทร</th><th>Email</th><th>วันเกิด</th><th>จัดการ</th>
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
<td>

<button class="btn btn-warning btn-sm"
data-bs-toggle="modal"
data-bs-target="#editModal<?= $u['id'] ?>">✏️</button>

<form method="post" class="d-inline">
<input type="hidden" name="id" value="<?= $u['id'] ?>">
<button name="delete_user"
onclick="return confirm('ลบข้อมูลนี้?')"
class="btn btn-danger btn-sm">🗑️</button>
</form>

</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>
</div>
</div>

<!-- ================= ADD MODAL ================= -->
<div class="modal fade" id="addModal" data-bs-backdrop="static">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">
<form method="post">
<div class="modal-header">
<h5>➕ เพิ่มผู้ใช้</h5>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body row g-3">
<div class="col-md-4">
<label>ชื่อ</label>
<input name="name" class="form-control" required>
</div>
<div class="col-md-2">
<label>เพศ</label>
<select name="sex" class="form-select" required>
<option>ชาย</option><option>หญิง</option><option>อื่นๆ</option>
</select>
</div>
<div class="col-md-3">
<label>โทร</label>
<input name="phone" class="form-control">
</div>
<div class="col-md-3">
<label>Email</label>
<input name="email" class="form-control">
</div>
<div class="col-md-3">
<label>วันเกิด</label>
<input type="date" name="birthday" class="form-control">
</div>
</div>

<div class="modal-footer">
<button name="add_user" class="btn btn-neon">บันทึก</button>
</div>
</form>
</div>
</div>
</div>

<!-- ================= EDIT MODALS ================= -->
<?php foreach ($users as $u): ?>
<div class="modal fade" id="editModal<?= $u['id'] ?>" data-bs-backdrop="static">
<div class="modal-dialog modal-lg modal-dialog-centered">
<div class="modal-content">
<form method="post">
<div class="modal-header">
<h5>✏️ แก้ไขผู้ใช้</h5>
<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body row g-3">
<input type="hidden" name="id" value="<?= $u['id'] ?>">

<div class="col-md-4">
<label>ชื่อ</label>
<input name="name" class="form-control" value="<?= $u['name'] ?>" required>
</div>

<div class="col-md-2">
<label>เพศ</label>
<select name="sex" class="form-select">
<option <?= $u['sex']=="ชาย"?"selected":"" ?>>ชาย</option>
<option <?= $u['sex']=="หญิง"?"selected":"" ?>>หญิง</option>
<option <?= $u['sex']=="อื่นๆ"?"selected":"" ?>>อื่นๆ</option>
</select>
</div>

<div class="col-md-3">
<label>โทร</label>
<input name="phone" class="form-control" value="<?= $u['phone'] ?>">
</div>

<div class="col-md-3">
<label>Email</label>
<input name="email" class="form-control" value="<?= $u['email'] ?>">
</div>

<div class="col-md-3">
<label>วันเกิด</label>
<input type="date" name="birthday" class="form-control" value="<?= $u['birthday'] ?>">
</div>
</div>

<div class="modal-footer">
<button name="edit_user" class="btn btn-neon">บันทึก</button>
</div>
</form>
</div>
</div>
</div>
<?php endforeach; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
