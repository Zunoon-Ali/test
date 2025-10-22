<?php
include 'db.php';

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $grade = $_POST['grade'];

    $conn->query("UPDATE student_table SET name='$name' , age='$age' , grade='$grade' WHERE id=$id");    
    header("location: dashboard.php");
    exit;
}



$id= $_GET['id'];
$sql = "SELECT * FROM student_table WHERE id=$id";
$update_result = $conn->query($sql);
$update_info = $update_result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
</head>
<body>



    <form action="" method="POST">
        <input type="hidden" class="form-control"  value="<?= $update_info['id']?>" name="id">
        <input type="text" class="form-control"  value="<?= $update_info['name']?>" name="name">
        <input type="number" class="form-control" value="<?= $update_info['age']?>" name="age">
        <select name="grade" id="">
            <option value="A+" <?= $update_info['grade']=='A+'?'selected':''; ?>>A+</option>
            <option value="A" <?= $update_info['grade']=='A'?'selected':''; ?>>A</option>
            <option value="B" <?= $update_info['grade']=='B'?'selected':''; ?>>B</option>
            <option value="C" <?= $update_info['grade']=='C'?'selected':''; ?>>C</option>
            <option value="D" <?= $update_info['grade']=='D'?'selected':''; ?>>C</option>
        </select>
        <button type="submit" name="update">Update</button>
    </form>
    
</body>
</html>