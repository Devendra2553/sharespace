<?php
        include 'connection.php';

        session_start();
        if(!isset($_SESSION['user'])){
                header('location:index.php?msg=please login first');
        }

        if(isset($_GET['delete_post'])){
                $id = $_GET['delete_post'];
                mysqli_query($con, "DELETE FROM user_post WHERE id = '$id'");
        }

        if(isset($_GET['delete_comment'])){
                $id = $_GET['delete_comment'];
                mysqli_query($con, "DELETE FROM comments WHERE id = '$id'");
        }
?>
<html>
    <head>
        <title>ShareSpace - Manage User Posts</title>
        <link rel="shortcut icon" type="x-icon" href="../sharespace.ico">
        <link rel="stylesheet" href="../css/admin2.css">
    </head>
    <body>
        <div class="extra">
            <div class="greeting">
                <div class="main-logo">ShareSpace</div>
                <div class="manageheading">Manage Posts</div>
                <a href="users.php"><button class="switch">Users</button></a>
            </div>

            <div class="container">
                <?php $select_post = mysqli_query($con, "SELECT * FROM user_post ORDER BY id DESC");
                        if(mysqli_num_rows($select_post) > 0){
                                while($fetch_post = mysqli_fetch_assoc($select_post)){ 
                                        $select_user = mysqli_query($con, "SELECT profile_pic , username FROM user WHERE id = ".$fetch_post['userid']." ");
                                        while($fetch_user = mysqli_fetch_assoc($select_user)){ ?>
                                 
                <div class="content">

                        <div class="post-section">

                                <div class="account">
                                        <img class="userprofile" src="../images/<?php echo $fetch_user['profile_pic']; ?>">
                                        <div class="username"><b><?php echo $fetch_user['username']; ?></b></div>
                                </div>
                                <img class="post" src="../images/<?php echo $fetch_post['post_img']; ?>" style="margin-bottom:5px;">
                                
                                <?php if($fetch_post['post_disc']){ ?>
                                <div class="disc"><b><?php echo $fetch_user['username']; ?></b> <?php echo $fetch_post['post_disc']; ?> </div>
                                <?php } ?>
                                        
                                <span style="margin-left: 5px;" class="likes_count">Total likes: <?php echo $fetch_post['likes']; ?></span>
                                <a href="posts.php?delete_post=<?php echo $fetch_post['id']; ?>">
                                        <button class="delbtn" onclick="return confirm('Are you sure want to delete this post?');">Delete this post</button>
                                </a>
                        </div>

                        <div class="comments-section">

                                <div class="comments">
                                <?php $select_comment = mysqli_query($con, "SELECT * FROM comments WHERE postid = ".$fetch_post['id']." ORDER BY id DESC");
                                        if(mysqli_num_rows($select_comment) > 0){
                                                while($fetch_comment = mysqli_fetch_assoc($select_comment)){ 
                                                        $select_user = mysqli_query($con, "SELECT username FROM user WHERE id = ".$fetch_comment['userid']." ");
                                                                while($fetch_user = mysqli_fetch_assoc($select_user)){
                                ?>

                                        <span class="comment" id="comments">
                                                <a href="posts.php?delete_comment=<?php echo $fetch_comment['id']; ?>">
                                                        <img src="../images/delete.png" alt="delete" class="delcm" onclick="return confirm('Are you sure want to delete this comment?');">
                                                </a>
                                                <b><?php echo $fetch_user['username']; ?></b>
                                                   <?php echo $fetch_comment['comment']; ?>
                                        </span>


                                <?php }}}else{ echo "<p style='color:gray; text-align:center;'>No comments yet</p>"; } ?>

                                </div>

                        </div>
                </div>
                <?php } } }else{ echo "<h1 style='color:white;' >NO POSTS YET.</h1>"; } ?>
            </div>    
        </div>
    </body>
</html>