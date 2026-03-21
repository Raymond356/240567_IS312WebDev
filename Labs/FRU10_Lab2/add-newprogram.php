<?php
/*
Author: Raymond Bonaven
Unit: IS312
*/

$conn = new mysqli("localhost", "root", "", "FRU10");

if ($conn->connect_error) {
    die("Connection failed");
}

$code = $_POST['ProgramCode'];
$name = $_POST['ProgramName'];

$sql = "INSERT INTO Program VALUES ('$code', '$name')";

if ($conn->query($sql) == TRUE) {
    echo "<h2>Program Added Successful</h2>";
} else {
    echo "<h2>Error!</h2>";
}

$conn->close();
?>