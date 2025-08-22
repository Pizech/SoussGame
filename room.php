<?php
$roomId = $_GET['roomId'];
$slot_id = $_GET['slot_id'];

// connect to database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "rooms";
$sqlObj = new mysqli($servername, $username, $password, $dbname);

if ($sqlObj->connect_error) {
    die("Connection failed: " . $sqlObj->connect_error);
}
// fetch username and pfp from the database
$query = $sqlObj->query("SELECT player_name, player_pfp FROM $roomId WHERE slot_id = $slot_id");

if ($query && $query->num_rows > 0) {
    $row = $query->fetch_assoc();
    $username = $row['player_name'];
    $pfp = $row['player_pfp'];
} else {
    $username = null;
    $pfp = null;}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Game</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php if ($username && $pfp): ?>
        <img src="<?php echo htmlspecialchars($pfp); ?>" width="100">
        <p><?php echo htmlspecialchars($username); ?></p>
        <?php
        if ($slot_id == 1) {
            // for the game creator
            echo '<form method="post" action="roomStart.php">';
            echo '<input type="hidden" name="slot_id" value="' . htmlspecialchars($slot_id) . '">';
            echo '<input type="hidden" name="roomId" value="' . htmlspecialchars($roomId) . '">';
            echo '<button type="submit">Start Game</button>';
            echo '</form>';
        } else {
            // go to roomstart and wait
            // for the game creator
            echo '<form method="post" action="roomStart.php">';
            echo '<input type="hidden" name="slot_id" value="' . htmlspecialchars($slot_id) . '">';
            echo '<input type="hidden" name="roomId" value="' . htmlspecialchars($roomId) . '">';
            echo '<button type="submit">Join Game</button>';
            echo '</form>';
        }
        ?>
    <?php else: ?>
        <p>No user found for this slot.</p>
    <?php endif; ?>
</body>
</html>

