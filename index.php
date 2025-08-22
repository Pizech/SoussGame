<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Join or Create Room</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .pfp-option {
            width: 80px; height: 80px;
            border: 2px solid transparent;
            border-radius: 50%;
            cursor: pointer;
            margin: 5px;
        }
        input[type="radio"] {
            display: none;
        }
        input[type="radio"]:checked + img {
            border-color: blue;
        }
    </style>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>دخل اسمك واختار صورة</h2>

    <!-- one form for both actions -->
    <form id="userForm" method="POST">
        <label>الاسم:</label><br>
        <input type="text" name="username" required><br><br>
        <label>الصورة:</label><br>
        <div class="pfp-container">
        <?php 
            $images = glob("images/*.{png,jpg,jpeg}", GLOB_BRACE); 
            foreach ($images as $img) {
            echo "
            <label>
                <input type='radio' name='pfp' value='$img' required>
                <img src='$img' class='pfp-option'>
            </label>
            ";
            }
        ?>
        </div>
        <br><br>

        <!-- two buttons with different targets -->
        <button type="submit" formaction="joinRoom1.php">ادخل غرفة</button>
        <button type="submit" formaction="createRoom.php">اعمل غرفة</button>
    </form>
</body>
</html>
