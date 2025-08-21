<?php

    include 'connection.php';
    error_reporting(0);
        
    session_start();
    $receiver = $_SESSION['receiver'];
    $user = $_SESSION['user_id'];

    $select_msg = mysqli_query($con, "SELECT * FROM msgs WHERE sender='$receiver' && receiver='$user' || sender='$user'  && receiver='$receiver'");
    if(mysqli_num_rows($select_msg) > 0){
        while($fetch_msg = mysqli_fetch_assoc($select_msg)){
        if($fetch_msg['sender'] == $user){
?>

    <div class="msg outgoing"> <?php echo $fetch_msg['msg']; ?> </div>

<?php }else{ ?>

    <div class="msg incoming"> <?php echo $fetch_msg['msg']; ?> </div>

<?php 
        }
    }
} else {
    echo "<p style='color:grey; text-align: center;'>Start a conversation</p>";
}
?>
