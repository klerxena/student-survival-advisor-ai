<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "student_survival"
);

if($conn->connect_error)
{
    die("Connection Failed: " . $conn->connect_error);
}

?>