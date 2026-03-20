<?php

session_start();

include "../../backend/db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM admin WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result) > 0){

    $admin = mysqli_fetch_assoc($result);

    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_email'] = $admin['email'];

    echo json_encode(["status"=>"success"]);

}else{

    echo json_encode(["status"=>"error"]);

}

?>