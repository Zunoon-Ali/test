<?php
include 'db.php';
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


    <form action="" method="GET">
        <input type="text" class="form-control" placeholder="Search By Name" name="search">
        <button type="submit">Search</button>
        <a href="dashboard.php">Reset</a>
    </form>

    <form action="" method="GET">
        <input type="number" class="form-control" placeholder="Search By Id"  name="id">
        <button type="submit">Search</button>
        <a href="dashboard.php">Reset</a>
    </form>

    <form action="insert.php" method="POST">
        <input type="text" class="form-control" placeholder="Your Name" name="name">
        <input type="number" class="form-control" placeholder="Your age" name="age">
        <select name="grade" id="">
            <option value="A+">A+</option>
            <option value="A">A</option>
            <option value="B">B</option>
            <option value="C">C</option>
            <option value="D">D</option>
        </select>
        <button type="submit" name="add_det">Add Details</button>
    </form>


    
    <table class="table table-striped">
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Age</th>
            <th>Grade</th>
            <th>Action</th>
        </tr>

        <?php
            $sql ="SELECT * FROM student_table";

            if (isset($_GET['search']) && $_GET['search'] != '') {
                $search= $conn->real_escape_string($_GET['search']);
                $sql = "SELECT * FROM student_table WHERE name LIKE '%$search%'";
            } 

            if (isset($_GET['id']) && ($_GET['id']) != '') {
                $id = $conn->real_escape_string(($_GET['id']));
                $sql = "SELECT * FROM student_table WHERE id LIKE '%$id%'";
            }

            $result= $conn->query($sql);
            while ($row =$result->fetch_assoc()) {
            echo"
            <tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['age']}</td>
                <td>{$row['grade']}</td>
                <td class='actions'>
                    <a href='edit.php?id={$row['id']}'>Edit</a>
                    <a href='delete.php?id={$row['id']}'>Delete</a>
                </td>
                
            </tr>

            ";
        }

        ?>
        
    </table>
    
</body>
</html>