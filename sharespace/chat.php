<?php

    include 'connection.php';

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

    $select_user = mysqli_query($con, "SELECT * FROM user WHERE id = $user_id;");
    $fetch_user = mysqli_fetch_assoc($select_user);
    $user = $fetch_user['id'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="x-icon" href="sharespace.ico">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShareSpace - Chat</title>
    <link rel="stylesheet" href="css/chat.css">
    <script src="js/jQuery.js"></script>
    <script src="js/navbar.js"></script>
</head>
<body>
    <div id="addnavbar"></div>
    <div class="container">


        <form action="chat.php" method="GET" class="searchbox">
            <input type="text" name="search_query" placeholder="Enter user name">
            <input type="submit" value="search" name="search" class="button">
        </form>


        <div class="box">
        
        <?php

        if(isset($_GET['search_query'])) {

            $search_query = $_GET['search_query'];

            $select_user = mysqli_query($con, "SELECT * FROM user WHERE username LIKE '%$search_query%' AND id <> '$user'");
            if(mysqli_num_rows($select_user) > 0){
            while($fetch_user = mysqli_fetch_assoc($select_user)){
        ?> 
            <a class="usersname" href="msg.php?receiver=<?php echo $fetch_user['id']?>">
                <div class="userlist">
                    <div class="account">
                        <img class="userprofile" src="images/<?php echo $fetch_user['profile_pic']; ?>">
                        <div class="username">
                            <div class="fullname">
                                <b>
                                    <?php echo $fetch_user['fname']; ?> 
                                    <?php echo $fetch_user['lname']; ?> 
                                </b>
                            </div>
                            <?php echo $fetch_user['username']; ?>
                        </div>
                    </div>
                </div>
            </a>

        <?php }}}else{ echo "<p style='color:gray; text-align:center;'>No users yet</p>"; } ?>

        </div>

    </div>
</body>
</html>