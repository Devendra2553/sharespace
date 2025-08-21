<?php

session_start();
if(isset($_POST['submit'])){
    $user = $_POST['username'];
    $_SESSION['user'] = $user;

    if($user){
        header('location: users.php');
    }
}

?>

<html>
    <head>
        <title>ShareSpace - Admin Login</title>
        <link rel="shortcut icon" type="x-icon" href="../sharespace.ico">
        <link rel="stylesheet" href="../css/admin.css">
        <script src="../js/jQuery.js"></script>
        <script src="../js/admin_login.js"></script>
    </head>
    <body>
    <div class="container">
        <div class="logo">ShareSpace</div>
        <form method="POST" id="admin-form" class="box" style="padding-bottom: 40px;">

            <h1 id="label-login">Login Here Admin</h1>
            
            <label id="label-username">Username:</label>
            <input id="username" type="text" name="username">
            
            <label id="label-password">Password:</label>
            <input id="password" type="password" name="password">
            
            <button type="submit" name="submit" id="btn-login" class="button abtn">Login</button>
            
        </form>

    </div>

    </body>
</html>