<?php
include "connection.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "SELECT * FROM tbl_student WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
}

if(isset($_POST['update'])){
    $id = $_POST['id']; // important
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $email = $_POST['email'];

    $update = "UPDATE tbl_student 
               SET name='$name',
                   gender='$gender',
                   address='$address',
                   email='$email'
               WHERE id='$id'";

    if(mysqli_query($conn, $update)){
        echo "Update success!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
