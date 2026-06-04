
<?php
$dbservername="localhost";
$dbusername="root";
$dbpassword="";
$dbname="ticketing";
$conn = new mysqli($dbservername,$dbusername,$dbpassword,$dbname);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

if (isset($_POST['save'])) {

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $ticket_number = $_POST['ticket_number'];
    $department = $_POST['department'];
    $request = $_POST['request_type'];

    $sql = "INSERT INTO ticket
            (fname, lname, ticket_number, department, request_type)
            VALUES
            ('$fname', '$lname', '$ticket_number', '$department', '$request')";

    if ($conn->query($sql)) {
        echo "Data saved successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();

?>