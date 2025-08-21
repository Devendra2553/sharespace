<?php

    include 'connection.php';

    error_reporting(0);
    $msg = $_GET['msg'];

    session_start();
    if(isset($_POST["login"])){

        $username = $_POST["username"];
        $password = $_POST["password"];

        $query = mysqli_query($con, "SELECT * FROM user WHERE `username` LIKE '$username' AND `password` LIKE '$password'");

      if ($query){

            $user_id = mysqli_fetch_assoc($query);
            $_SESSION['user_id'] = $user_id['id'];

        if ($username === $user_id['username']){
            header('location:feed.php');
        }
        else{
            header('location:login.php?msg=incorrect email or password');
        }
      }
    
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="x-icon" href="sharespace.ico">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShareSpace - Login</title>
    <link rel="stylesheet" href="css/login.css">
    <script src="js/jQuery.js"></script>
    <script src="js/login.js"></script>
</head>
<body>
    
    <div class="container">

        <div class="logo">ShareSpace</div>

        <form id="login-form" method="POST" class="box" style="padding-bottom: 40px;">

            <h1 id="label-login" style="grid-column: 1/3; text-align:center; margin-bottom: 0;">Login Here</h1>
            <div id="msg" style="grid-column: 1/3; text-align:center; color:red;"><?php echo $msg; ?></div>
            
            <label>Username:</label>
            <input type="text" name="username" id="Lemail">
            
            <label>Password:</label>
            <input type="text" name="password" id="Lpassword">
            
            <button id="btn-login" type="submit" name="login">Login</button>
            <a href="index.php" style="grid-column: 1/3; text-align:center;">Don't have an account?</a>
            
        </form>

    </div>

</body>
</html>