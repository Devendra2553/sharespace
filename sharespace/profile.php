<?php

    require 'connection.php';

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

        $fname = $_POST['fname'];
        $lname = $_POST['lname'];
        $bio = mysqli_real_escape_string($con, $_POST['bio']);
        $email = $_POST['email'];
        $username = $_POST['username'];

        if ($_FILES['profile_pic']['size'] != 0) {
            $file = $_FILES["profile_pic"]["name"];
            $temp = $_FILES["profile_pic"]["tmp_name"];
            $folder = "images/".$file;
            move_uploaded_file($temp, $folder);
        }else{
            $file = $fetch_user['profile_pic'];
        }

        $query1 = mysqli_query($con, "UPDATE user SET profile_pic = '$file', fname = '$fname', lname = '$lname', bio = '$bio', email = '$email', username = '$username' WHERE id = '$user_id'");

        if($query1){
            header("location:profile.php");
        }
    }

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        mysqli_query($con,"DELETE FROM user_post WHERE id = '$id'");
        mysqli_query($con,"DELETE FROM comments WHERE postid = '$id'");
        mysqli_query($con,"DELETE FROM likes WHERE postid = '$id'");
    }

    if(isset($_POST['changeDisc'])){
        $id = $_POST['post_id'];
        $post_disc = $_POST['post_disc'];
        mysqli_query($con,"UPDATE user_post SET post_disc = '$post_disc' WHERE id = '$id'");
    }

    if (isset($_POST['addpost'])){

        if ($_FILES['post_img']['size'] != 0) {
            $file = $_FILES["post_img"]["name"];
            $temp = $_FILES["post_img"]["tmp_name"];
            $folder = "images/".$file;
            move_uploaded_file($temp, $folder);
        
            $post_disc = $_POST['post_disc'];
            mysqli_query($con, "INSERT INTO user_post VALUES('', '$file', '$post_disc', '$user_id', '0')");
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="shortcut icon" type="x-icon" href="sharespace.ico">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShareSpace - Profile</title>
    <link rel="stylesheet" href="css/profile.css">
    <script src="js/jQuery.js"></script>
    <script src="js/navbar.js"></script>
</head>
<body>
<div id="addnavbar"></div>

     <div class="container">
         <form method="post" class="box" enctype="multipart/form-data">
             
            <input type="hidden" name="id" value="<?php echo $fetch_user['id'];?>">
            
            <img class="profile_pic" src="images/<?php echo $fetch_user['profile_pic']; ?>">
                 
            <div class="change_pic">
                <label>Change Profile Photo: </label>
                <input type="file" name="profile_pic" id="profile_pic" style="margin-top: 5px; color:aliceblue;">
            </div>
            
            <label>Username: </label>
            <input type="text" name="username" value="<?php echo $fetch_user['username'];?>">
            
            <label>First Name: </label>
            <input type="text" name="fname" value="<?php echo $fetch_user['fname'];?>">
            
            <label>Last Name: </label>
            <input type="text" name="lname" value="<?php echo $fetch_user['lname'];?>">
            
            <label>Email: </label>
            <input type="email" name="email" value="<?php echo $fetch_user['email'];?>">
            
            <label>Bio: </label>
            <textarea name="bio" rows="5" name="bio" style="resize: none;" placeholder="Add bio..."><?php echo $fetch_user['bio'];?></textarea>
            
            <div class="btns">
                <a href="changepass.php" class="button changepass">Change Password</a>
                <button type="submit" name="submit" class="button edit">Edit</button>
            </div>
            <a href="logout.php" class="button logout">Log Out</a>
    
        </form>

        <form method="POST" class="box" enctype="multipart/form-data">
   
           <label>Add New Post: </label>
           <input type="file" name="post_img" id="post_img" style="color:aliceblue;">
   
           <label>About Post: </label>
           <textarea name="post_disc" cols="30" rows="2" style="resize: none; padding: 5px;" placeholder="Write a caption..."></textarea>
   
           <button type="submit" name="addpost" class="button add">Add Post</button>
   
       </form>

    </div>


    <div class="container_post">
    <?php
        $select_post = mysqli_query($con, "SELECT * FROM user_post WHERE userid = '$user_id'");
        if(mysqli_num_rows($select_post) > 0){
            while($fetch_post = mysqli_fetch_assoc($select_post)){
    ?> 
        <div class="content">

            <div class="posts-section">
                <img class="post" src="images/<?php echo $fetch_post['post_img']; ?>">
                
                <form method="POST" class="post_updt">
                    <span class="likes_count" style="width: 100px; margin-left:5px"><?php echo $fetch_post['likes']; ?> likes</span>
                    <input type="hidden" name="post_id" value="<?php echo $fetch_post['id']?>">
                    <input type="text" class="disc cm" name="post_disc" value="<?php echo $fetch_post['post_disc']; ?>" placeholder="Change caption...">
                    <input type="submit" name="changeDisc" class="disc b" value="Change">
                    <a href="profile.php?delete=<?php echo $fetch_post['id']; ?>">
                        <input type="button"  class="disc del" name="delete" value="Delete" onclick="return confirm('Are you sure want to delete this post?');">
                    </a>
                </form>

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

            </div>
        </div>
<?php
            }
        }
        else{
        echo "<h1 style='color:white;'>NO POSTS YET.</h1>";
        }
    ?>
    </div>

</body>
</html>