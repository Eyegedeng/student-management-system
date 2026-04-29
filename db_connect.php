<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'student_db';

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("数据库连接失败:" . $conn->connect_error);
}
// echo "数据库连接成功!<br>";
$conn->set_charset("utf8mb4");
