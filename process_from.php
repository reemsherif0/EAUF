<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "eauf_db";

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// استلام البيانات وتأمينها
$name = htmlspecialchars($_POST['name']);
$email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
$message = htmlspecialchars($_POST['message']);

// استخدام prepared statement لحماية البيانات
$stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $message);

if ($stmt->execute()) {
    echo "تم إرسال رسالتك بنجاح!";
} else {
    echo "حدث خطأ أثناء الإرسال: " . $stmt->error;
}

// إغلاق الاتصال
$stmt->close();
$conn->close();
?>