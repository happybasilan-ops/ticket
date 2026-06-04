<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ticket_db";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

if (isset($_POST["save"])) {

    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $dept = $_POST["dept"];
    $age = $_POST["age"];
    $user = $_POST["username"];
    $pass = $_POST["pass"];

    $sql = "INSERT INTO user_info
    (fname, lname, dept, age, username, password)
    VALUES
    ('$fname', '$lname', '$dept', '$age', '$user', '$pass')";

    if ($conn->query($sql) === TRUE) {
        echo "Record saved successfully!";
    } else {
        echo "ERROR: " . $conn->error;
    }
}

$conn->close();
?>