<?php
include "../config.php";

# =========================
# DEBUG SETUP
# =========================
$debug_dir = __DIR__ . "/debug";
$debug_file = $debug_dir . "/log.txt";

// إنشاء المجلد إذا مش موجود
if (!file_exists($debug_dir)) {
    mkdir($debug_dir, 0777, true);
}

// دالة تسجيل
function debug_log($msg) {
    global $debug_file;
    $time = date("Y-m-d H:i:s");
    file_put_contents($debug_file, "[$time] $msg\n", FILE_APPEND);
}

header("Content-Type: application/json");

debug_log("===== New Request =====");

# =========================
# قراءة البيانات
# =========================
$api_serial = $_POST['api_serial'] ?? '';
debug_log("Received serial: " . $api_serial);

if(empty($api_serial)){
    debug_log("ERROR: Empty serial");
    echo json_encode([]);
    exit;
}

# =========================
# التحقق من الجهاز
# =========================
$q = mysqli_query($connect, "SELECT * FROM pc_info WHERE api_serial='$api_serial'");

if(!$q){
    debug_log("DB ERROR: " . mysqli_error($connect));
    echo json_encode([]);
    exit;
}

if(mysqli_num_rows($q) == 0){
    debug_log("Device not found");
    echo json_encode([]);
    exit;
}

$pc = mysqli_fetch_assoc($q);
$pc_id = $pc['id'];

debug_log("Device found: ID = $pc_id");

# =========================
# جلب الأوامر
# =========================
$cmds = [];
$q2 = mysqli_query($connect, "SELECT * FROM commands WHERE archivedIt=0");

if(!$q2){
    debug_log("DB ERROR (commands): " . mysqli_error($connect));
    echo json_encode([]);
    exit;
}

while($row = mysqli_fetch_assoc($q2)){
    $cmds[] = $row['fullcommand'];
}

debug_log("Commands count: " . count($cmds));

# =========================
# إرسال النتيجة
# =========================
$response = [
    "pc_id" => $pc_id,
    "commands" => $cmds
];

debug_log("Response: " . json_encode($response));

echo json_encode($response);
