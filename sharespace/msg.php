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
    
    $receiver = $_GET['receiver'];
    $_SESSION['receiver'] = $receiver;
    
    $select_receiver = mysqli_query($con, "SELECT * FROM user WHERE id = '$receiver' ");
    $fetch_receiver = mysqli_fetch_assoc($select_receiver);
    
    
    if(isset($_POST['Send'])){
        $msg = mysqli_real_escape_string($con, $_POST['msg']);
        if($msg != ''){

            $query = mysqli_query($con, "INSERT INTO msgs VALUES('', '$msg', '$user_id', '$receiver')");

        }
    }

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
        <div class="box chatbox">
            <a style="text-decoration: none; color: black;" href="view.php?id=<?php echo $fetch_receiver['id']; ?>">
                <div class="account">
                        <img class="userprofile" src="images/<?php echo $fetch_receiver['profile_pic']; ?>">
                        <div class="username">
                            <div class="fullname">
                                <b>
                                    <?php echo $fetch_receiver['fname']; ?> 
                                    <?php echo $fetch_receiver['lname']; ?> 
                                </b>
                            </div>
                            <?php echo $fetch_receiver['username']; ?>
                        </div>
                </div>
            </a>
    
            <div class="msgs_area" id="msgs_area"> <?php include 'get.php'; ?> </div>

            <form method="POST" class="typing">
                <input type="text" name="msg" placeholder="type a message.." autofocus class="msgtype">
                <button type="submit" name="Send" class="button">Send</button>
            </form>

        </div>
    </div>

</body>

<script>
    
    $(document).ready(function(){
    var autoScrollEnabled = true;
    var lastScrollTop = 0;

    function refreshDivAndScrollToBottom() {
        var divToRefresh = $('#msgs_area');
        var url = 'get.php';
        
        $.ajax({
            url: url,
            method: 'GET',
            success: function(data) {
                divToRefresh.html(data);
                if (autoScrollEnabled) {
                    divToRefresh.scrollTop(divToRefresh.prop("scrollHeight"));
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }

    var refreshInterval = setInterval(refreshDivAndScrollToBottom, 100);

    $('#msgs_area').scroll(function() {
        var div = $(this)[0];
        var scrollTop = div.scrollTop;
        var scrollHeight = div.scrollHeight;
        var clientHeight = div.clientHeight;
        
        if (scrollHeight - scrollTop - clientHeight <= 10) {
            if (!autoScrollEnabled) {
                refreshInterval = setInterval(refreshDivAndScrollToBottom, 1000);
                autoScrollEnabled = true;
            }
        } else {
            clearInterval(refreshInterval);
            autoScrollEnabled = false;
        }
        lastScrollTop = scrollTop;
    });
});


</script>

</html>