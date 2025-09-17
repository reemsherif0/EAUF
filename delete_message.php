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

// التحقق من وجود معرف الرسالة
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // تحويل إلى عدد صحيح لمنع الأخطاء الأمنية
    $sql = "DELETE FROM messages WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        echo "✅ تم حذف الرسالة بنجاح!";
    } else {
        echo "❌ خطأ في الحذف: " . $conn->error;
    }
}

$conn->close();

// إعادة التوجيه إلى قائمة الرسائل بعد الحذف
header("Location: messages.php");
exit();
?>