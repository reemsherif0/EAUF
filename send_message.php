<?php
if (isset($_GET['name']) && isset($_GET['email']) && isset($_GET['message'])) {
    $name = $_GET['name'];
    $email = $_GET['email'];
    $message = $_GET['message'];

    $to = "e.a.u.f@gmail.com"; // ✨ استبدلها ببريدك الإلكتروني
    $subject = "رسالة جديدة من موقعك";
    $body = "الاسم: $name\nالبريد الإلكتروني: $email\n\nالرسالة:\n$message";
    $headers = "From: $email";

    if (mail($to, $subject, $body, $headers)) {
        echo "✅ تم إرسال الرسالة بنجاح!";
    } else {
        echo "❌ فشل في إرسال البريد الإلكتروني.";
    }
} else {
    echo "❌ لم يتم استقبال البيانات بشكل صحيح.";
}
?>