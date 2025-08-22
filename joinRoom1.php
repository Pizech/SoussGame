<?php
$username = $_POST['username'];
$pfp = $_POST['pfp'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دخل</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>دخل رقم الروم</h2>
    <form action="" method="post">
        <label for="roomId">Room ID:</label>
        <input type="text" id="roomId" name="roomId" required>
        <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>">
        <input type="hidden" name="pfp" value="<?php echo htmlspecialchars($pfp); ?>">
        <button type="submit">search</button>
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['roomId'])) {
        $roomid = $_POST['roomId'];
        header("Location: joinRoom2.php?roomId=" . urlencode($roomid) . "&username=" . urlencode($username) . "&pfp=" . urlencode($pfp));
        exit;
    }
    ?>
</body>
</html>



