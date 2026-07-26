<?php
    // DB connection
    $host = "localhost";
    $username = "root";
    $password = "";//null
    $database = "dbcart";

    $conn = new mysqli($host, $username, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
?>