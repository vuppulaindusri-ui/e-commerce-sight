<?php
$conn = new mysqli("localhost", "root", "indu@2005", "eliteshop");

if($conn->connect_error){
    die("Failed: " . $conn->connect_error);
}

echo "Connected Successfully!";
?>