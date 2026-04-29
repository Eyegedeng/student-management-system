<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>添加新学生 - Day3</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h3 style="text-align: center;">添加新学生</h3>
    <form action="do_add.php" method="post">
        <label>姓名:</label>
        <input type="text" name="name" required placeholder="请输入姓名">

        <label>年龄:</label>
        <input type="number" name="age" required min="10" max="50">

        <label>性别:</label>
        <select name="gender" required>
            <option value="">请选择性别</option>
            <option value="男">男</option>
            <option value="女">女</option>
        </select>

        <label>班级:</label>
        <input type="text" name="class" required placeholder="例如:计算机三班"><br>
        <br>
        <button type="submit">添加提交</button>
    </form>

    <div class="back">
        <a href="list.php"> <--返回学生列表 </a>
    </div>
</body>

</html>