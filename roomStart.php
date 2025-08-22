<?php

// connect to database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "rooms";
$sqlObj = new mysqli($servername, $username, $password, $dbname);

if ($sqlObj->connect_error) {
    die("Connection failed: " . $sqlObj->connect_error);
}

$roomId = $_POST['roomId'];
$slot_id = $_POST['slot_id'];

// Pick a random row for food and meme
$arr = $sqlObj->query("SELECT food, meme FROM room WHERE roomid = '$roomId' ORDER BY RAND() LIMIT 1");
$arr = mysqli_fetch_all($arr, MYSQLI_ASSOC);



// First set EVERY active player (not NULL) to food
$sqlObj->query("UPDATE $roomId 
    SET hashom='" . $arr[0]['food'] . "' 
    WHERE player_name IS NOT NULL");

// Now pick 2 random active players
$result = $sqlObj->query("SELECT slot_id 
    FROM $roomId 
    WHERE player_name IS NOT NULL 
    ORDER BY RAND() LIMIT 2");

while ($row = $result->fetch_assoc()) {
    $id = $row['slot_id'];

    // Set these 2 to انت الحاشومي
    $sqlObj->query("UPDATE $roomId 
    SET hashom='انت الحاشومي' 
    WHERE slot_id=$id");
}

//get hashom or not
$hash = $sqlObj->query("SELECT hashom FROM $roomId WHERE slot_id = '$slot_id'");
$hash = mysqli_fetch_assoc($hash);

// Fetch all active players
$sql = "SELECT player_name, player_pfp, hashom 
        FROM $roomId 
        WHERE player_name IS NOT NULL";

$result = $sqlObj->query($sql);

$players = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $players[] = [
            'player_name' => $row['player_name'],
            'player_pfp'  => $row['player_pfp'],
        ];
    }
}
if ($slot_id==1)
{
    $arrRan = range(0, count($players)-1);
    shuffle($arrRan);
    
    // Convert to JSON
    $ranJson = json_encode($arrRan);
    
    // Update the room row
    $sqlObj->query("UPDATE room 
    SET adv = '$ranJson' 
    WHERE roomID = '$roomId'");
}
// Fetch back
$sqlGetArr = $sqlObj->query("SELECT adv FROM room WHERE roomID = '$roomId'");
$row = mysqli_fetch_assoc($sqlGetArr);
$ranArray = json_decode($row['adv'], true); // PHP array


$response = [
    'food'    => $arr[0]['food'],  
    'meme'    => $arr[0]['meme'],  
    'hashom'  => $hash['hashom'],
    'players' => $players,  
    'ran'     => $ranArray
];

$json = urlencode(json_encode($response));
header("Location: started.html?data=$json");
exit;



