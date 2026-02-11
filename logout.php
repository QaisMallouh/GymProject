<?php
session_start(); // بدء الجلسة


session_destroy();

// إعادة توجيه المستخدم
header("Location: Home.php");
exit;
?>
