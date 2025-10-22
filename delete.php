<?php
include 'db.php';

if (isset($_GET['id'])) {
   $id= $_GET['id'];
   $conn->query("DELETE FROM student_table WHERE id=$id"); 
   
}
header("location: dashboard.php");
exit;
?>