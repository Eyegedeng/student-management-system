<?php
require_once 'db_connect.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $age = isset($_POST['age']) ? (int)$_POST['age'] : 0;
    $gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
    $class = isset($_POST['class']) ? trim($_POST['class']) : '';

    if ($id <= 0 || empty($name) || $age <= 0 || empty($gender) || empty($class)) {
        echo "<script>alert('数据填写不完整');window.location.href='edit.php?id=$id';</script>";
        exit;
    };

    $stmt = $conn->prepare("UPDATE students SET
    name = ?,
    age = ?,
    gender = ?,
    `class` = ?
    WHERE id = ?");
    $stmt->bind_param("sissi" ,$name ,$age ,$gender ,$class ,$id);
    
    if($stmt->execute()){
        echo "<h2 style='text-align:center; color:green;'>更改成功!</h2>";
        echo "<p style='text-align:center;'>三秒后自动返回列表</p>";
        header("refresh:3;url=list.php");
        exit;
    }else{
        echo "更改失败" . $conn->error;
    }
    $stmt->close();
}else{
    echo "非法访问!";
}
$conn->close();
?>
