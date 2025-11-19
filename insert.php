<?php
    include './connection.php';
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $name=$_POST['name'];
        $gender=$_POST['gender'];
        $address=$_POST['address'];
        $email=$_POST['email'];
        $insert="INSERT INTO tbl_student (name,gender,address,email) 
        VALUES ('$name','$gender','$address','$email')";
        $ex=mysqli_query($conn,$insert);
        
        $select_id="SELECT id FROM tbl_student ORDER BY id DESC LIMIT 1";
        $result=mysqli_query($conn,$select_id);
        $id=mysqli_fetch_assoc($result)['id'];
        echo $id;
    }