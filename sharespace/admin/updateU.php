<?php
  include 'connection.php';

  session_start();
  if(!isset($_SESSION['user'])){
          header('location:index.php?msg=please login first');
  }
  
  $id = $_GET["id"];

  $select_user = mysqli_query($con, "SELECT * FROM user WHERE id = $id;");
  $fetch_user = mysqli_fetch_assoc($select_user);

  if(isset($_POST['submit'])){

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $bio = $_POST['bio'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($_FILES['profile_pic']['size'] != 0) {
        $file = $_FILES["profile_pic"]["name"];
        $temp = $_FILES["profile_pic"]["tmp_name"];
        $folder = "../images/".$file;
        move_uploaded_file($temp, $folder);
    }else{
        $file = $fetch_user['profile_pic'];
    }

    $query1 = mysqli_query($con, "UPDATE user SET profile_pic = '$file', fname = '$fname', lname = '$lname', bio = '$bio', email = '$email', username = '$username', password = '$password' WHERE id = '$id'");
    if($query1){
      header('location: users.php');
    }
}
?>

<html>
<head>
  <title>ShareSpace - Update User</title>
  <link rel="shortcut icon" type="x-icon" href="../sharespace.ico">
  <link rel="stylesheet" href="../css/admin.css">
</head>
  <body>
    <div class="container">
      <?php
        $select_user = mysqli_query($con, "SELECT * FROM user");
        while($fetch_user = mysqli_fetch_assoc($select_user)){
          if ($fetch_user['id'] == $id ){
        ?>
        <div class="greeting">Update User Details
          <a href="users.php" style="text-decoration:none;">
            <Cancel class="switch" style="margin: 0;">Cancel</Cancel>
          </a>
        </div>

        <form method="post" class="box" enctype="multipart/form-data">
             
            <input type="hidden" name="id" value="<?php echo $fetch_user['id'];?>">
            
            <img class="profile_pic" style="width: 150px; object-fit: cover;" src="../images/<?php echo $fetch_user['profile_pic']; ?>">
                 
            <div class="change_pic">
                <label>Change Profile Photo: </label>
                <input type="file" name="profile_pic" id="profile_pic" style="margin-top: 5px; color:aliceblue; border:none;">
            </div>
            
            <label>Username: </label>
            <input type="text" name="username" value="<?php echo $fetch_user['username'];?>">
            
            <label>First Name: </label>
            <input type="text" name="fname" value="<?php echo $fetch_user['fname'];?>">
            
            <label>Last Name: </label>
            <input type="text" name="lname" value="<?php echo $fetch_user['lname'];?>">
            
            <label>Bio: </label>
            <textarea name="bio" rows="5" name="bio" style="resize: none;" placeholder="Add bio..."><?php echo $fetch_user['bio'];?></textarea>
            
            <label>Email: </label>
            <input type="text" name="email" value="<?php echo $fetch_user['email'];?>">
            
            <label>Password: </label>
            <input type="text" name="password" value="<?php echo $fetch_user['password'];?>">
            
            <button type="submit" name="submit" class="button abtn">Update</button>
    
        </form>

        <?php
            }
          }
        ?>
    </div>
  </body>
</html>