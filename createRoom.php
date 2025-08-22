<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "rooms";

$tips = [
    "عندما ينضر حمدي في المراة لا يجد انعكاس لان هناك حمدي واحد فقط",
    "عندما يقوم حمدي بتمارين الضغط فهو في الحقيقة يدفع الأرض إلى الأسفل",
    "عندما يزورك حمدي في بيتك تصبح أنت الضيف",
    "يرتدي حمدي نظارة شمسية ليحمي الشمس من عينيه",
    "عندما ولد حمدي قام بتسمية والديه",
    "عندما يقوم حمدي بتحميل تطبيق فيقوم التطبيق بقبول سياسات وشروط حمدي",
    "عندما اخترع كراهم بيل الهاتف وجد ١٣ مكالمة فائتة من حمدي",
    "عندما يتكلم حمدي تشكره الكلمات على استخدامه لها",
    "عندما يعطس حمدي.. الفيروسات تمرض",
    "في المدرسة يرفع الأساتذة أيديهم قبل التحدث إلى حمدي",
    "تغيب عباس دي حمدي يومين عن الدراسة وهذان اليومان يعرفان الآن بعطلة نهاية الأسبوع",
    "ذات يوم قام عباس دي حمدي باختبار كشف الكذب فاعترف الجهاز بكل شيء",
    "عباس دي حمدي ساعد الممرضة عند ولادته",
    "في أحد الأيام قطع حمدي الإشارة الحمراء فأوقفه الشرطي، فأعطى حمدي مخالفة للشرطي",
    "من المستحيل أن تهاجم الفيروسات حمدي، لا يوجد شيء غبي للغاية ليهاجم الحكومة حمدي"
];

$randomTip = $tips[array_rand($tips)];

$egyptian_foods = [
    // فطور ومقبلات
    "فول مدمس", "طعمية (فلافل)", "بيض بالبسطرمة", "جبنة قريش", "سلطة طحينة", "متبل باذنجان",
    "بابا غنوج", "سلطة خضراء", "شوربة عدس", "شوربة كريمة دجاج",

    // أطباق رئيسية
    "كشري", "ملوخية", "حمام محشي", "فراخ مشوية", "كباب", "كفتة", "طاجن بامية", "مسقعة",
    "فتة باللحم", "فراخ بالزبدة", "لحم بالعجين", "طاجن كوارع", "سمك بالفرن", "سمك مشوي", "ورق عنب",
    "محشي كوسة", "محشي كرنب", "محشي فلفل", "أرز بالخلطة", "حمام محشي أرز",

    // أكلات سريعة / شارع
    "سندويتش شاورما فراخ", "سندويتش شاورما لحمة", "كبدة إسكندراني", 
    "سجق إسكندراني", "طعمية بالطعم الأصلي", "فول بالسمن البلدي", "سندويتش فول بالطماطم",
    
    // حلويات
    "كنافة", "بسبوسة", "أم علي", "قطايف", "زلابية", "حلاوة طحينية", "مهلبية", "بلح الشام", "قلب اللوز", "غريبة", "كعك العيد",
    
    // مشروبات مصرية تقليدية
    "شاي بالنعناع", "قهوة تركية", "عرقسوس", "قرفة بالحليب", "تمر هندي", "قمر الدين",
    
    // أطباق جانبية
    "بطاطس محمرة", "بطاطس بالخل", "مخلل خيار وجزر", "سلطة طماطم وخيار", "حمص بالطحينة", "فاصوليا بالزبدة"
];

$randomFood = $egyptian_foods[array_rand($egyptian_foods)];


$sqlObj = new mysqli($servername, $username, $password, $dbname);

$roomId = uniqid("room_"); // unique room id, like room_64e7a8c...


if ($sqlObj->connect_error) {
    die("Connection failed: " . $sqlObj->connect_error);
}

// create table for the room
$sql = "CREATE TABLE $roomId (
    slot_id INT AUTO_INCREMENT PRIMARY KEY,
    player_name VARCHAR(20) DEFAULT NULL,
    player_pfp VARCHAR(50) DEFAULT NULL,
    hashom VARCHAR(50) DEFAULT True,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";$sqlObj->query($sql);

// insert 10 empty slots
for ($i = 1; $i <= 10; $i++) {
    $sqlObj->query("INSERT INTO $roomId (player_name) VALUES (NULL)");
}

$sqlObj->query("INSERT INTO room (roomID, created_at, meme, food) VALUES ('$roomId', NOW(), '$randomTip', '$randomFood')");





// run code from deleteRoom.php here
include "deleteRoom.php";

// then continue with the rest of this file




$username = $_POST['username'];
$pfp = $_POST['pfp'];

$sqlObj->query("UPDATE $roomId SET player_name = '$username', player_pfp = '$pfp' WHERE slot_id = 1");

header("Location: room.php?roomId=" . urlencode($roomId) . "&slot_id=" . urlencode("1"));
exit;
