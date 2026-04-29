# 学生信息管理系统

一个基于 PHP + MySQL 开发的简单学生管理系统，
实现学生信息的增删改查和搜索功能。

---

## 功能介绍

- 学生列表展示
- 添加学生
- 修改学生
- 删除学生
- 姓名搜索

---

## 技术栈

- **后端**：PHP 8 + MySQL
- **数据库连接**：mysqli
- **前端**：HTML5 + CSS3（自定义样式）
- **开发环境**：XAMPP / Apache
- **版本控制**：Git

---

## 项目截图

首页：
![首页截图](imgs/list.png)

添加页面：
![添加页面截图](imgs/add.png)

删除：
![删除截图](imgs/delete.png)

搜索功能：
![搜索页面截图](imgs/search.png)

---

## 安装运行步骤

### 1. 克隆项目
git clone https://github.com/Eyegedeng/student-management-system.git

### 2. 导入数据库
创建 students 数据库
导入 students.sql 文件

### 3. 配置数据库
修改：
db_connect.php

### 4. 运行项目
放到：
htdocs/
然后访问：
http://localhost/student-management-system/list.php

---

## 项目亮点

- 使用 Prepared Statement 防止 SQL 注入
- 使用 confirm() 防止误删
- 支持模糊搜索
- 代码结构清晰，方便扩展

---

## 作者

姓名：黄景波
目标岗位：PHP开发实习生
