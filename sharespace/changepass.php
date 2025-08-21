<?php

require 'connection.php';
error_reporting(0);

session_start();
$user_id = $_SESSION['user_id'];
if(!isset($user_id)){
    header('location:login.php?msg=Please Login First');
}

$select_user = mysqli_query($con, "SELECT * FROM user WHERE id = $user_id;");
$fetch_user = mysqli_fetch_assoc($select_user);

if(!isset($fetch_user)){
    header('location:login.php?msg=Please Login First');
}


if(isset($_POST['submit'])){

    $password = $_POST['password'];
    $newpassword = $_POST['newpassword'];
    $cnfpassword = $_POST['cnfpassword'];

    $select = mysqli_query($con, "SELECT password FROM user WHERE id = '$user_id'");
    $check_password = mysqli_fetch_assoc($select);

    if($check_password['password'] === $password) {
        if($newpassword === $cnfpassword){
            $query = mysqli_query($con, "UPDATE user SET password = '$cnfpassword' WHERE id = '$user_id'");
            if($query){
                header("location:profile.php");
            }
        }else{
            $msg = "Password Doesn't Match";
        }
    }else{
        $msg = "Wrong old password ";
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <link rel="shortcut icon" type="x-icon" href="sharespace.ico">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShareSpace - Password Change</title>
    <link rel="stylesheet" href="css/profile.css">
    <script src="js/jQuery.js"></script>
    <script src="js/navbar.js"></script>
</head>
<body>
<div id="addnavbar"></div>

<div class="container">
    <form method="post" class="box" enctype="multipart/form-data">

        <h1 style="grid-column: 1/3; text-align:center; margin-bottom: 0; color: #436397">Change your password</h1>
        <div id="msg" style="grid-column: 1/3; text-align:center; color:red;"><?php echo $msg; ?></div>
    
        <label>Old Password:</label>
        <input type="password" name="password" id="password">

        <label>New Password:</label>
        <input type="password" name="newpassword" id="password">
        
        <label>Confirm Password:</label>
        <input type="password" name="cnfpassword" id="cnfpassword">
   
        <button type="submit" name="submit" class="button" style="grid-column: 1/3;">Done</button>   

   </form>
</div>
</body>
</html>