<?php
    include './connection.php';
    $id = $_POST['id'];
    $del = "DELETE FROM tbl_student WHERE id=$id";
    $ex = mysqli_query($conn,$del);
?>