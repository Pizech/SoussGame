<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "rooms";


$sqlObj = new mysqli($servername, $username, $password, $dbname);

if ($sqlObj->connect_error) {
    die("Connection failed: " . $sqlObj->connect_error);
}
$username = $_GET['username'];
$pfp = $_GET['pfp'];
$roomId = $_GET['roomId'];

// Get the first slot where player_name is NULL
$result = $sqlObj->query("SELECT slot_id FROM `$roomId` WHERE player_name IS NULL ORDER BY slot_id ASC LIMIT 1");
$slot_id = null;
if ($result && $row = $result->fetch_assoc()) {
    $slot_id = $row['slot_id'];
}

$sqlObj->query("UPDATE `$roomId` SET player_name = '$username', player_pfp = '$pfp' WHERE player_name IS NULL ORDER BY slot_id ASC LIMIT 1");

header("Location: room.php?roomId=" . urlencode($roomId) . "&slot_id=" . urlencode($slot_id));
exit;



