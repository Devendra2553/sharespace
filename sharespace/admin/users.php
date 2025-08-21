<?php
    include 'connection.php';

    session_start();
    if(!isset($_SESSION['user'])){
            header('location:index.php?msg=please login first');
    }

    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        $userid = $_GET['userid'];
        mysqli_query($con, "DELETE FROM user WHERE id = '$id'");
        mysqli_query($con, "DELETE FROM user_post WHERE userid = '$userid'");
        mysqli_query($con, "DELETE FROM comments WHERE userid = '$userid'");
        mysqli_query($con, "DELETE FROM likes WHERE userid = '$userid'");
     }
?>
<html>
    <head>
        <title>ShareSpace - Manage Users</title>
        <link rel="shortcut icon" type="x-icon" href="../sharespace.ico">
        <link rel="stylesheet" href="../css/admin.css">
    </head>
    <body>
        <div class="extra">
            <div class="greeting">
                <div class="main-logo">ShareSpace</div>
                <div class="manageheading">Manage Users</div>
                <a href="posts.php"><button class="switch">Posts</button></a>
            </div>
            <?php
                $select_users = mysqli_query($con, "SELECT * FROM user");
                if(mysqli_num_rows($select_users) > 0){
                    ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>PHOTO</th>
                    <th>USERNAME</th>
                    <th>FIRST NAME</th>
                    <th>LAST NAME</th>
                    <th>EMAIL</th>
                    <th>BIO</th>
                    <th>PASSWORD</th>
                    <th style="width: 150px;">MANAGE</th>
                    </tr>
            <?php
                while($fetch_users = mysqli_fetch_assoc($select_users)){
            ?> 
                <tr>
                    <td><?php echo $fetch_users['id']; ?></td>
                    <td><img src="../images/<?php echo $fetch_users['profile_pic']; ?>" style="height: 100px; width: 100px; border-radius: 50%;"></td>
                    <td><?php echo $fetch_users['username']; ?></td>
                    <td><?php echo $fetch_users['fname']; ?></td>
                    <td><?php echo $fetch_users['lname']; ?></td>
                    <td><?php echo $fetch_users['email']; ?></td>
                    <td style="text-align: start;"><?php echo $fetch_users['bio']; ?></td>
                    <td><?php echo $fetch_users['password']; ?></td>
                    <td>
                        <a href="updateU.php?id=<?php echo $fetch_users['id']; ?>"><button class="manage">Update</button></a>
                        <a href="users.php?delete=<?php echo $fetch_users['id']; ?>&userid=<?php echo $fetch_users['id']; ?>"><input type="button" class="manage" name="delete" value="Delete" onclick="return confirm('Are you sure want to delete this user?');"></a>
                    </td>
                </tr>
            <?php
                    }
                }
                else{
                    echo "<h1>No users yet.</h1>";
                }
            ?>
            </table>
        </div>
    </body>
</html>