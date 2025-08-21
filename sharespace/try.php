<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Search</title>
</head>
<body>
    <h2>Search Users</h2>
    <form action="try.php" method="GET">
        <input type="text" name="search_query" placeholder="Enter user name">
        <button type="submit">Search</button>
    </form>

    <?php
    // Handle Form Submission
    if(isset($_GET['search_query'])) {
        $search_query = $_GET['search_query'];

        // Connect to your database
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "sharespace";

        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Query to search for users by name
        $sql = "SELECT * FROM user WHERE username LIKE '%$search_query%'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<h3>Search Results:</h3>";
            echo "<ul>";
            while($row = $result->fetch_assoc()) {
                echo "<li>" . $row["username"] . "</li>";
            }
            echo "</ul>";
        } else {
            echo "No results found";
        }

        $conn->close();
    }
    ?>
</body>
</html>
