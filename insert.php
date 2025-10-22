<?php
include 'db.php';

if (isset($_POST['add_det'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $grade = $_POST['grade'];

    $sql="INSERT INTO student_table (name , age , grade) VALUES ('$name' , '$age' , '$grade')";
    $conn->query($sql);
}

header("location: dashboard.php");
exit;
?>