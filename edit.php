<?php
require_once 'db_connect.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] :0;
if($id <= 0){
    echo "非法访问!";
    exit();
}

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i" ,$id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if(!$row){
    echo "该学生信息不存在!";
    exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>修改学生信息</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h3 style="text-align: center;">修改学生信息</h3>
    <form action="do_edit.php" method="post">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <label>姓名</label>
        <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
        <label>年龄</label>
            <input type="number" name="age" value="<?php echo $row['age']; ?>" required>
        <label>性别</label>
            <select name="gender" required>
                <option value="">请选择性别</option>
                <option value="男" <?php echo $row['gender'] == '男'? 'selected': '' ?>>男</option>
                <option value="女" <?php echo $row['gender'] == '女'? 'selected': '' ?>>女</option>
            </select>
        <label>班级</label>
            <input type="text" name="class" value="<?php echo $row['class']; ?>" required>
        <button type="submit">保存修改</button>
    </form>
    <div class="back">
        <a href="list.php"> <--返回学生列表 </a>
    </div>
</body>
</html>