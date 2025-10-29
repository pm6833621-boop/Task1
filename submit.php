<?php
include("connect.php"); // include the connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];

    // Insert data into the table
    $sql = "INSERT INTO users (name) VALUES ('$name')";

    if (mysqli_query($conn, $sql)) {
        echo "<h3>Data inserted successfully! Hello, " . htmlspecialchars($name) . ".</h3>";
        echo '<a href="index.php">Go Back</a>';
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>
