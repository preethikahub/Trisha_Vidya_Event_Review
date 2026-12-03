<?php
$host='localhost'; $user='root'; $pass=''; $db='ganesh_chaturthi_feedback';
$conn=new mysqli($host,$user,$pass,$db);
if($conn->connect_error){ die('Database connection failed. Please check XAMPP MySQL and database settings.'); }
$conn->set_charset('utf8mb4');
?>