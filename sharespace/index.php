<?php

    include 'connection.php';

    error_reporting(0);
    $msg = $_GET['msg'];

    if (isset($_POST['submit'])){

        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $email = $_POST['email'];
        $username = $_POST['username'];
        $password = $_POST['password'];

        $check_username= mysqli_query($con, "SELECT username FROM user where username = '".$_POST['username']."' ");

        if(mysqli_num_rows($check_username) > 0) {
            $msg = "username already exists";
        }else{
            $query = mysqli_query($con, "INSERT INTO user VALUES('', 'default.jpg', '$fname', '$lname','', '$email', '$username', '$password')");
        }

        if($query){
            session_start();
            $query = mysqli_query($con, "SELECT * FROM user WHERE `username` LIKE '$username' AND `password` LIKE '$password'");
            $user_id = mysqli_fetch_assoc($query);
            $_SESSION['user_id'] = $user_id['id'];

            header("location: feed.php");
        }

    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="x-icon" href="sharespace.ico">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShareSpace - Register</title>
    <link rel="stylesheet" href="css/login.css">
    <script src="js/jQuery.js"></script>
    <script src="js/login.js"></script>
</head>
<body>

<div class="container">

    <div class="logo">ShareSpace</div>
    
    <form method="POST" class="box" id="signup-form" style="padding-bottom: 40px;">

        <h1 id="label-signup" style="grid-column: 1/3; text-align:center; margin-bottom: 0;">Register Here</h1>
        <div id="msg" style="grid-column: 1/3; text-align:center; color:red;"><?php echo $msg; ?></div>
        
        <label>First Name:</label>
        <input type="text" name="fname" id="fname">
        
        <label>Last Name:</label>
        <input type="text" name="lname" id="lname">
        
        <label>Email:</label>
        <input type="email" name="email" id="email">
        
        <label>Username:</label>
        <input type="text" name="username" id="username">
        
        <label>Password:</label>
        <input type="password" name="password" id="password">
        
        <label>Confirm Password:</label>
        <input type="password" name="cnfpassword" id="cnfpassword">
        
        <button id="btn-signup" type="submit" name="submit">Submit</button>
        <a href="login.php" style="grid-column: 1/3; text-align:center;">Already have an account?</a>
        
    </form>

</div>

</body>
</html>