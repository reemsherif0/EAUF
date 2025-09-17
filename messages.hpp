<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "eauf_db";

// إنشاء الاتصال بقاعدة البيانات
$conn = new mysqli($servername, $username, $password, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// جلب جميع الرسائل من قاعدة البيانات
$sql = "SELECT id, name, email, message, created_at FROM messages ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>عرض الرسائل</title>
  <style>
    table {
      width: 100%;
      border-collapse: collapse;
    }
    table, th, td {
      border: 1px solid black;
    }
    th, td {
      padding: 10px;
      text-align: left;
    }
    .delete-btn {
      color: red;
      text-decoration: none;
      font-weight: bold;
    }
    .delete-btn:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <h2>📩 الرسائل المستلمة</h2>
  <table>
    <tr>
      <th>الرقم</th>
      <th>الاسم</th>
      <th>البريد الإلكتروني</th>
      <th>الرسالة</th>
      <th>التاريخ</th>
      <th>حذف</th>
    </tr>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["id"] . "</td>";
            echo "<td>" . $row["name"] . "</td>";
            echo "<td>" . $row["email"] . "</td>";
            echo "<td>" . $row["message"] . "</td>";
            echo "<td>" . $row["created_at"] . "</td>";
            echo "<td><a href='delete_message.php?id=" . $row["id"] . "' class='delete-btn' onclick='return confirm(\"هل تريد حذف هذه الرسالة؟\")'>🗑 حذف</a></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>لا توجد رسائل حتى الآن</td></tr>";
    }
    ?>
  </table>
</body>
</html>

<?php
$conn->close();
?>