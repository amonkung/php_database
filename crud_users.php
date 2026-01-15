<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "db_connect.php";

/* ================= บันทึก (เพิ่ม / แก้ไข) ================= */
if (isset($_POST['save'])) {

    $id       = $_POST['id'];
    $name     = $_POST['name'];
    $sex      = $_POST['sex'] ?? '';
    $phone    = $_POST['phone'];
    $email    = $_POST['email'];
    $birthday = $_POST['birthday'];

    if ($id == "") {
        // เพิ่ม
        $sql = "INSERT INTO users (name, sex, phone, email, birthday)
                VALUES ('$name','$sex','$phone','$email','$birthday')";
    } else {
        // แก้ไข
        $sql = "UPDATE users SET
                name='$name',
                sex='$sex',
                phone='$phone',
                email='$email',
                birthday='$birthday'
                WHERE id='$id'";
    }

    mysqli_query($conn, $sql);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

/* ================= ยืนยันลบจริง ================= */
if (isset($_POST['confirm_delete'])) {
    $id = $_POST['id'];
    mysqli_query($conn, "DELETE FROM users WHERE id='$id'");
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

/* ================= โหมดการทำงาน ================= */
$mode = "form"; // form | edit | delete
$data = [
    'id'       => '',
    'name'     => '',
    'sex'      => '',
    'phone'    => '',
    'email'    => '',
    'birthday' => ''
];

if (isset($_GET['edit'])) {
    $mode = "edit";
    $id = $_GET['edit'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
    $data = mysqli_fetch_assoc($result);
}

if (isset($_GET['confirm'])) {
    $mode = "delete";
    $id = $_GET['confirm'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
    $data = mysqli_fetch_assoc($result);
}

/* ================= ดึงข้อมูลทั้งหมด ================= */
$users = mysqli_query($conn, "SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>CRUD USER</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h3 class="text-center mb-4">ระบบจัดการข้อมูลผู้ใช้</h3>

<?php if ($mode == "delete"): ?>
<!-- ================= หน้ายืนยันลบ ================= -->
<div class="card border-danger shadow mb-4">
    <div class="card-header bg-danger text-white">
        ⚠️ ยืนยันการลบข้อมูล
    </div>
    <div class="card-body">
        <p class="fw-bold text-danger">คุณต้องการลบข้อมูลนี้ใช่หรือไม่?</p>

        <ul class="list-group mb-3">
            <li class="list-group-item"><strong>ชื่อ:</strong> <?= $data['name'] ?></li>
            <li class="list-group-item"><strong>เพศ:</strong> <?= $data['sex'] ?></li>
            <li class="list-group-item"><strong>โทร:</strong> <?= $data['phone'] ?></li>
            <li class="list-group-item"><strong>Email:</strong> <?= $data['email'] ?></li>
            <li class="list-group-item"><strong>วันเกิด:</strong> <?= $data['birthday'] ?></li>
        </ul>

        <form method="post">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">
            <button name="confirm_delete" class="btn btn-danger">🗑️ ยืนยันลบ</button>
            <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">ยกเลิก</a>
        </form>
    </div>
</div>

<?php else: ?>
<!-- ================= ฟอร์ม เพิ่ม / แก้ไข ================= -->
<div class="card shadow mb-4">
    <div class="card-header <?= $mode=="edit" ? "bg-warning" : "bg-primary" ?> text-white">
        <?= $mode=="edit" ? "แก้ไขข้อมูลผู้ใช้" : "เพิ่มข้อมูลผู้ใช้" ?>
    </div>
    <div class="card-body">
        <form method="post">
            <input type="hidden" name="id" value="<?= $data['id'] ?>">

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">ชื่อ</label>
                    <input type="text" name="name" class="form-control" required value="<?= $data['name'] ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label d-block">เพศ</label>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="sex" id="sex_male"
                               value="ชาย" <?= $data['sex']=="ชาย" ? "checked" : "" ?>>
                        <label class="form-check-label" for="sex_male">ชาย</label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="sex" id="sex_female"
                               value="หญิง" <?= $data['sex']=="หญิง" ? "checked" : "" ?>>
                        <label class="form-check-label" for="sex_female">หญิง</label>
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">เบอร์โทร</label>
                    <input type="text" name="phone" class="form-control" value="<?= $data['phone'] ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $data['email'] ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">วันเกิด</label>
                <input type="date" name="birthday" class="form-control" value="<?= $data['birthday'] ?>">
            </div>

            <button name="save" class="btn btn-success">
                <?= $mode=="edit" ? "อัปเดตข้อมูล" : "บันทึกข้อมูล" ?>
            </button>

            <?php if ($mode=="edit"): ?>
                <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">ยกเลิก</a>
            <?php endif; ?>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- ================= ตารางแสดงข้อมูล ================= -->
<div class="card shadow">
    <div class="card-header bg-dark text-white">
        รายชื่อผู้ใช้
    </div>
    <table class="table table-striped table-hover text-center mb-0">
        <thead class="table-secondary">
            <tr>
                <th>ID</th>
                <th>ชื่อ</th>
                <th>เพศ</th>
                <th>โทร</th>
                <th>Email</th>
                <th>วันเกิด</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($users)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['sex'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['birthday'] ?></td>
                <td>
                    <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
                    <a href="?confirm=<?= $row['id'] ?>" class="btn btn-danger btn-sm">ลบ</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</div>
</body>
</html>
