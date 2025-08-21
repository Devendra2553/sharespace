
<?php
    $con = mysqli_connect("localhost", "root", "", "sharespace");
    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }
?>