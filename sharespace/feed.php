<?php

include 'connection.php';

session_start();
$userid = $_SESSION['user_id'];

if(!isset($userid)){
        header('location:login.php?msg=Please Login First');
}
        
$select_user = mysqli_query($con, "SELECT * FROM user WHERE id = $userid;");
$fetch_user = mysqli_fetch_assoc($select_user);

if(!isset($fetch_user)){
        header('location:login.php?msg=Please Login First');
}

if (isset($_POST['liked'])) {
        $postid = $_POST['postid'];
        $result = mysqli_query($con, "SELECT * FROM user_post WHERE id=$postid");
        $row = mysqli_fetch_array($result);
        $n = $row['likes'];

        mysqli_query($con, "INSERT INTO likes (userid, postid) VALUES ($userid, $postid)");
        mysqli_query($con, "UPDATE user_post SET likes=$n+1 WHERE id=$postid");

        echo $n+1;
        exit();
}
if (isset($_POST['unliked'])) {
        $postid = $_POST['postid'];
        $result = mysqli_query($con, "SELECT * FROM user_post WHERE id=$postid");
        $row = mysqli_fetch_array($result);
        $n = $row['likes'];

        mysqli_query($con, "DELETE FROM likes WHERE postid=$postid AND userid=$userid");
        mysqli_query($con, "UPDATE user_post SET likes=$n-1 WHERE id=$postid");
        
        echo $n-1;
        exit();
}

if (isset($_POST['Comment'])){

        $postid = $_POST['postid'];
        $comment = mysqli_real_escape_string($con, $_POST['comment']);

        if($comment != ''){
                mysqli_query($con, "INSERT INTO comments VALUES('' , '$postid', '$userid', '$comment')");
        }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <link rel="shortcut icon" type="x-icon" href="sharespace.ico">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>ShareSpace - Feed</title>
        <link rel="icon" href="/css/favicon.ico">
        <link rel="stylesheet" href="css/feed.css">
        <script src="js/jQuery.js"></script>
        <script src="js/navbar.js"></script>
</head>
<body>
<div id="addnavbar"></div>

        <div class="container">
                <?php $select_post = mysqli_query($con, "SELECT * FROM user_post ORDER BY id DESC");
                        if(mysqli_num_rows($select_post) > 0){
                                while($fetch_post = mysqli_fetch_assoc($select_post)){ 
                                        $select_user = mysqli_query($con, "SELECT id,profile_pic,username FROM user WHERE id = ".$fetch_post['userid']." ");
                                        while($fetch_user = mysqli_fetch_assoc($select_user)){ ?>
                                 
                <div class="content">

                        <div class="post-section">

                                <a style="text-decoration: none; color: black;" href="view.php?id=<?php echo $fetch_user['id']; ?>">
                                <div class="account">
                                        <img class="userprofile" src="images/<?php echo $fetch_user['profile_pic']; ?>">
                                        <div class="username"><b><?php echo $fetch_user['username']; ?></b></div>
                                </div>
                                </a>

                                <img class="post" src="images/<?php echo $fetch_post['post_img']; ?>">
                                
                                <?php if($fetch_post['post_disc']){ ?>
                                <div class="disc"><b><?php echo $fetch_user['username']; ?></b> <?php echo $fetch_post['post_disc']; ?> </div>
                                <?php } ?>
                        
                        
                                <div class="likes">
                                        <?php $results = mysqli_query($con, "SELECT * FROM likes WHERE userid=".$userid." AND postid=".$fetch_post['id']."");
                                                if (mysqli_num_rows($results) == 1 ){ ?>
                
                                <img src="css/heart-red.png" alt="liked" class="unlike" data-id="<?php echo $fetch_post['id']; ?>">
                                <img src="css/heart.png" alt="unliked" class="like hide" data-id="<?php echo $fetch_post['id']; ?>">
                                
                                <?php }else{ ?>
                                        
                                        <img src="css/heart.png" alt="unliked" class="like" data-id="<?php echo $fetch_post['id']; ?>">
                                        <img src="css/heart-red.png" alt="liked" class="unlike hide" data-id="<?php echo $fetch_post['id']; ?>">
                                        <?php } ?>
                                        
                                        <span class="likes_count"><?php echo $fetch_post['likes']; ?> likes</span>
                                </div>
                        </div>

                        <div class="comments-section">

                                <div class="comments">
                                <?php $select_comment = mysqli_query($con, "SELECT * FROM comments WHERE postid = ".$fetch_post['id']." ORDER BY id DESC");
                                        if(mysqli_num_rows($select_comment) > 0){
                                                while($fetch_comment = mysqli_fetch_assoc($select_comment)){ 
                                                        $select_user = mysqli_query($con, "SELECT id , username FROM user WHERE id = ".$fetch_comment['userid']." ");
                                                                while($fetch_user = mysqli_fetch_assoc($select_user)){
                                ?>

                                <span class="comment" id="comments">
                                        <a style="text-decoration: none; color: black;" href="view.php?id=<?php echo $fetch_user['id']; ?>">
                                                <b><?php echo $fetch_user['username']; ?></b>
                                        </a>
                                        <?php echo $fetch_comment['comment']; ?>
                                </span>
                                        
                                <?php }}}else{ echo "<p style='color:gray; text-align:center;'>No comments yet</p>"; } ?>

                                </div>

                                <form method="post" class="type">
                                        <input type="hidden" name="postid" value="<?php echo $fetch_post['id']; ?>">
                                        <input type="text" name="comment" placeholder="Write a comment...">
                                        <button type="submit" name="Comment" value="Comment" class="button">Comment</button>
                                </form>

                        </div>
                </div>
                <?php } } }else{ echo "<h1 style='color:white;' >NO POSTS YET.</h1>"; } ?>
        </div>

<script src="js/LnC.js"></script>

</body>
</html>