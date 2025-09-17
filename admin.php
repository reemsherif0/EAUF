<?php
// معلومات الاتصال بقاعدة البيانات
$host = "localhost";
$dbname = "eauf_db";
$username = "root";
$password = "";

// إنشاء اتصال بقاعدة البيانات
$conn = new mysqli($host, $username, $password, $dbname);

// التحقق من نجاح الاتصال
if ($conn->connect_error) {
    die("❌ فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// استعلام جلب الرسائل
$sql = "SELECT * FROM messages ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>لوحة تحكم الرسائل</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <h2 class="mb-4 text-center">📩 الرسائل المستلمة</h2>
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>الاسم</th>
          <th>البريد الإلكتروني</th>
          <th>الرسالة</th>
          <th>التاريخ</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row["id"] ?></td>
              <td><?= htmlspecialchars($row["name"]) ?></td>
              <td><?= htmlspecialchars($row["email"]) ?></td>
              <td><?= nl2br(htmlspecialchars($row["message"])) ?></td>
              <td><?= $row["created_at"] ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center">لا توجد رسائل حتى الآن</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php $conn->close(); ?>
</body>
</html>