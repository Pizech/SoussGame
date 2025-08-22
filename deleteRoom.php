<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "rooms";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error);
}

// find old rooms (older than 30 min)
$result = $conn->query("SELECT roomID FROM room WHERE created_at < NOW() - INTERVAL 30 MINUTE");

while ($row = $result->fetch_assoc()) {
    $room = $row['roomID'];
    $conn->query("DROP TABLE IF EXISTS `$room`");  
    $conn->query("DELETE FROM room WHERE roomID='$room'");
}
