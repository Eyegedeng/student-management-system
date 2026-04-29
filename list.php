<?php
require_once 'db_connect.php';
$sql = "SELECT * FROM students ORDER BY id ASC";


// 搜索
$keyword = '';
$result ='';
if (isset($_GET['keyword']) && trim($_GET['keyword']) !== '') {
    $keyword = trim($_GET['keyword']);

    $stmt = $conn->prepare("SELECT * FROM students WHERE name LIKE ? ORDER BY id DESC");
    $like_keyword = "%" . $keyword . "%";
    $stmt->bind_param("s", $like_keyword);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
} else {
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>学生信息列表</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>学生信息管理系统</h1>
    <div class="search-box">
        <form action="" method="get">
            <input type="text" name="keyword" value="<?php echo htmlspecialchars($keyword) ?>" placeholder="输入姓名搜索..."><button type="submit">搜索</button>
        </form>
    </div>
    <?php
    if ($result->num_rows > 0) {
        echo '<table>';
        echo "<tr>
        <th>ID</th>
        <th>姓名</th>
        <th>年龄</th>
        <th>性别</th>
        <th>班级</th>
        <th>创建时间</th>
        <th>操作</th>
        </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['name']) . "</td>";
            echo "<td>" . $row['age'] . "</td>";
            echo "<td>" . $row['gender'] . "</td>";
            echo "<td>" . htmlspecialchars($row['class']) . "</td>";
            echo "<td>" . $row['created_at'] . "</td>";
            echo "<td>
                        <a href='edit.php?id=" . $row['id'] . "' class='btn-edit'>修改</a>
                        <a href='delete.php?id=" . $row['id'] . "' class='btn-delete'
                        onclick=\"return confirm('确定要删除这位学生吗？此操作不可恢复！')\">删除</a>
                </td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='error'>当前没有学生数据</p>";
    }
    ?>
    <p><a href="add.php">添加新学生</a></p>
    <p><a href="list.php">刷新列表</a></p>

    <?php
    $conn->close();
    ?>
</body>

</html>