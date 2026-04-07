<?php

$host = "localhost";
$username = "root";
$password = "pict123";
$database = "ebookshop";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("<div style='color:red; text-align:center; margin-top:50px;'>
            <h2>Connection Failed</h2>
            <p>" . $conn->connect_error . "</p>
         </div>");
}
?>