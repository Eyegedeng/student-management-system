<?php
require_once 'db_connect.php';
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $name = trim($_POST['name']);
    $age = (int)$_POST['age'];
    $gender = trim($_POST['gender']);
    $class = trim($_POST['class']);
    
    $stmt = $conn->prepare("INSERT INTO students (name ,age ,gender ,class)
    VALUES (?,?,?,?) ");
    $stmt->bind_param("siss" ,$name , $age , $gender ,$class);
    if ($stmt->execute()  == TRUE) {
        echo "<h2 style='text-align:center; color:green;'>添加成功!</h2>";
        echo "<p style='text-align:center;'>三秒后自动返回列表</p>";
        header("refresh:3;url=list.php");
        exit;
    }else{
        echo"添加失败" . $stmt->error;
    }
    $stmt->close();
}else{
    echo "非法访问";
}

$conn->close();
?>