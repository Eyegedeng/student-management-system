<?php
require_once 'db_connect.php';

if(isset($_GET['id']) && is_numeric($_GET['id'])){
    $id = (int)$_GET['id'];

    // $sql = "DELETE FROM students WHERE id = $id";

    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i" , $id);

    if($stmt->execute()=== TRUE){
echo "<h2 style='text-align:center; color:green;'>删除成功！</h2>";
        echo "<p style='text-align:center;'>3秒后返回列表...</p>";
        header("refresh:3;url=list.php");
        exit;
    } else {
        echo "删除失败: " . $conn->error;
    }
    $stmt->close();
} else {
    echo "非法操作！";
}

$conn->close();
?>