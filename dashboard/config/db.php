<?php
    session_start();
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "vms";

    $conn = mysqli_connect($host, $username, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    ?>