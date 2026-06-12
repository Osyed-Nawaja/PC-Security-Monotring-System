<?php
include "../config.php"; // يحتوي على $connect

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

debug_log("===== New Result Request =====");

# =========================
# معلومات إضافية
# =========================
$ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN';

debug_log("IP: " . $ip);
debug_log("User-Agent: " . $user_agent);

# =========================
# تحقق من الاتصال
# =========================
if(!$connect){
    debug_log("DB CONNECTION FAILED");
    echo json_encode([
        "status" => "error",
        "msg" => "Database connection failed"
    ]);
    exit;
}

# =========================
# تحقق من العمود في الجدول (Dynamic Column Setup)
# =========================
$colCheck = mysqli_query($connect, "SHOW COLUMNS FROM `live_report` LIKE 'answer_status'");
if (mysqli_num_rows($colCheck) == 0) {
    debug_log("Altering live_report to add answer_status column");
    mysqli_query($connect, "ALTER TABLE `live_report` ADD COLUMN `answer_status` INT DEFAULT 1");
}

# =========================
# قراءة البيانات
# =========================
$pc_id  = $_POST['pc_info_id'] ?? '';
$command = $_POST['command'] ?? '';
$result  = $_POST['result'] ?? '';

debug_log("Received pc_id: " . $pc_id);
debug_log("Command: " . $command);
debug_log("Result length: " . strlen($result));

# =========================
# تحقق من البيانات
# =========================
if(empty($pc_id)){
    debug_log("ERROR: pc_id is empty");
    echo json_encode([
        "status" => "error",
        "msg" => "pc_id empty"
    ]);
    exit;
}

# =========================
# حماية من SQL Injection
# =========================
$pc_id   = mysqli_real_escape_string($connect, $pc_id);
$command = mysqli_real_escape_string($connect, $command);
$result  = mysqli_real_escape_string($connect, $result);

# =========================
# تحقق أن الجهاز موجود
# =========================
$check_pc = mysqli_query($connect, "SELECT id FROM pc_info WHERE id='$pc_id'");

if(mysqli_num_rows($check_pc) == 0){
    debug_log("ERROR: PC not found");
    echo json_encode([
        "status" => "error",
        "msg" => "PC not found"
    ]);
    exit;
}

# =========================
# 🔥 إرسال للنظام NLP (مثل AJAX)
# =========================
$botReply = "No reply";
$answerStatus = 1;

$ch = curl_init();

$url = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/../NLP_mechanism.php";

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, [
    "received_txt" => $result,
    "command_name" => $command
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);

if(curl_errno($ch)){
    debug_log("CURL ERROR: " . curl_error($ch));
} else {
    debug_log("NLP RAW RESPONSE: " . $response);

    $json = json_decode(trim($response), true);

    if(isset($json['contentMsg'])){
        $botReply = $json['contentMsg'];
    } else {
        debug_log("WARNING: contentMsg not found");
    }

    if(isset($json['answer_status'])){
        $answerStatus = intval($json['answer_status']);
    }
}

curl_close($ch);

debug_log("Bot Reply: " . $botReply . " | Status: " . $answerStatus);

# =========================
# حماية قبل التخزين
# =========================
$botReply = mysqli_real_escape_string($connect, $botReply);

# =========================
# تنفيذ الإدخال
# =========================
$query = "
    INSERT INTO live_report (pc_info_id, user_msg, bot_msg, this_command, answer_status)
    VALUES ('$pc_id', '$result', '$botReply', '$command', '$answerStatus')
";

debug_log("SQL: " . $query);

$q = mysqli_query($connect, $query);

# =========================
# التحقق من النجاح
# =========================
if(!$q){
    debug_log("DB ERROR: " . mysqli_error($connect));
    echo json_encode([
        "status" => "error",
        "msg" => mysqli_error($connect)
    ]);
    exit;
}

$insert_id = mysqli_insert_id($connect);

debug_log("Insert SUCCESS - ID: " . $insert_id);

# =========================
# الرد النهائي
# =========================
echo json_encode([
    "status" => "success",
    "insert_id" => $insert_id,
    "bot_reply" => $botReply,
    "answer_status" => $answerStatus
]);
