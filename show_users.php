<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show User แสดงข้อมูลจากฐานข้อมูล ตาราง Users</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px 15px;
            text-align: center;
        }
        th {
            background: #0078d7;
            color: #fff;
        }
        tr:nth-child(even) {
            background: #f2f2f2;
        }
        tr:hover {
            background: #d0e7ff;
        }
    </style>
</head>
<body>
    <h1>แสดงข้อมูลจากฐานข้อมูล ตาราง Users</h1>
    <?php
        include 'db_connect.php';

        $sql = "SELECT * FROM users";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            echo "<table>";
            echo "<tr>
                    <th>รหัส</th>
                    <th>ชื่อสกุล</th>
                    <th>เพศ</th>
                    <th>โทรศัพท์</th>
                    <th>อีเมล</th>
                    <th>วันเกิด</th>
                  </tr>";
            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                    echo "<td>".$row['id']."</td>";
                    echo "<td>".$row['name']."</td>";
                    echo "<td>".$row['sex']."</td>";
                    echo "<td>".$row['phone']."</td>";
                    echo "<td>".$row['email']."</td>";
                    echo "<td>".$row['birthday']."</td>";
                echo "</tr>\n";
            }
            echo "</table>";
        } else {
            echo "<p style='text-align:center;color:#888;'>ไม่มีข้อมูลในระบบ</p>";
        }
        mysqli_close($conn);
    ?>
</body>
</html>
