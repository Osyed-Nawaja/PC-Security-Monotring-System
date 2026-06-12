<?php
include "header.php";
?>

<style>

body {
    background: linear-gradient(135deg, #f8fafc 0%, #eef2ff 100%) !important;
    color: #334155;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

/* ========================= */
/* Container */
/* ========================= */

.report-container {
    width: 95%;
    max-width: 1250px;
    margin: 140px auto 60px auto;
}

/* ========================= */
/* Header */
/* ========================= */

.report-header {
    background: linear-gradient(135deg, #0f172a, #1e293b);
    border-radius: 22px;
    padding: 35px;
    margin-bottom: 30px;
    box-shadow: 0 20px 45px rgba(15, 23, 42, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.08);
    position: relative;
    overflow: hidden;
}

.report-header::before {
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    right: -70px;
    top: -70px;
    background: rgba(59, 130, 246, 0.2);
    border-radius: 50%;
}

.report-header::after {
    content: "";
    position: absolute;
    width: 140px;
    height: 140px;
    left: -50px;
    bottom: -50px;
    background: rgba(16, 185, 129, 0.15);
    border-radius: 50%;
}

.report-title {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 34px;
    font-weight: 800;
    color: #ffffff;
    position: relative;
    z-index: 2;
    letter-spacing: -0.5px;
}

.report-subtitle {
    color: #94a3b8;
    margin-top: 8px;
    position: relative;
    z-index: 2;
    font-size: 15px;
}

/* ========================= */
/* Summary clickable cards */
/* ========================= */

.summary-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.summary-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    padding: 24px;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 10px 25px rgba(15, 23, 42, 0.05);
    border: 1px solid rgba(15, 23, 42, 0.08);
    text-decoration: none;
    color: #0f172a;
    position: relative;
    overflow: hidden;
    min-height: 150px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.summary-card:hover {
    transform: translateY(-5px);
    border-color: rgba(15, 23, 42, 0.15);
    box-shadow: 0 15px 35px rgba(15, 23, 42, 0.1);
}

.summary-card::before {
    content: "";
    position: absolute;
    width: 115px;
    height: 115px;
    right: -35px;
    bottom: -35px;
    border-radius: 50%;
    opacity: 0.1;
}

.summary-card::after {
    content: "";
    position: absolute;
    left: 24px;
    right: 24px;
    bottom: 16px;
    height: 6px;
    border-radius: 20px;
    background: #e2e8f0;
}

.summary-number {
    font-family: 'Space Grotesk', sans-serif;
    font-size: 36px;
    font-weight: 700;
    line-height: 1;
    position: relative;
    z-index: 2;
}

.summary-label {
    color: #64748b;
    font-weight: 700;
    font-size: 13.5px;
    position: relative;
    z-index: 2;
}

.summary-icon {
    width: 46px;
    height: 46px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    font-weight: 800;
    position: relative;
    z-index: 2;
}

.total-card { border-left: 6px solid #3b82f6; }
.total-card::before { background: #3b82f6; }
.total-card .summary-icon { background: rgba(59, 130, 246, 0.08); color: #2563eb; }
.total-card::after { background: linear-gradient(90deg, #3b82f6 100%, #e2e8f0 100%); }

.normal-card { border-left: 6px solid #10b981; }
.normal-card::before { background: #10b981; }
.normal-card .summary-icon { background: rgba(16, 185, 129, 0.08); color: #059669; }
.normal-card::after { background: linear-gradient(90deg, #10b981 100%, #e2e8f0 100%); }

.warning-card { border-left: 6px solid #f59e0b; }
.warning-card::before { background: #f59e0b; }
.warning-card .summary-icon { background: rgba(245, 158, 11, 0.08); color: #d97706; }
.warning-card::after { background: linear-gradient(90deg, #f59e0b 100%, #e2e8f0 100%); }

.risk-card { border-left: 6px solid #ef4444; }
.risk-card::before { background: #ef4444; }
.risk-card .summary-icon { background: rgba(239, 68, 68, 0.08); color: #dc2626; }
.risk-card::after { background: linear-gradient(90deg, #ef4444 100%, #e2e8f0 100%); }

.undefined-card { border-left: 6px solid #6b7280; }
.undefined-card::before { background: #6b7280; }
.undefined-card .summary-icon { background: rgba(107, 114, 128, 0.08); color: #4b5563; }
.undefined-card::after { background: linear-gradient(90deg, #6b7280 100%, #e2e8f0 100%); }

/* ========================= */
/* Report item */
/* ========================= */

.report-item {
    background: #ffffff;
    padding: 26px;
    border-radius: 20px;
    margin-bottom: 20px;
    box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
    border: 1px solid rgba(15, 23, 42, 0.06);
    border-left: 7px solid #cbd5e1;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.report-item:hover {
    transform: translateY(-3px);
    border-color: rgba(15, 23, 42, 0.12);
    box-shadow: 0 15px 35px rgba(15, 23, 42, 0.08);
}

.report-item.normal { border-left-color: #10b981; }
.report-item.warning { border-left-color: #f59e0b; }
.report-item.risk { border-left-color: #ef4444; }
.report-item.undefined { border-left-color: #6b7280; }

.status-badge {
    padding: 8px 16px;
    border-radius: 99px;
    font-size: 12px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    letter-spacing: 0.5px;
}

.status-normal {
    background: rgba(16, 185, 129, 0.08);
    color: #059669;
    border: 1px solid rgba(16, 185, 129, 0.15);
}

.status-warning {
    background: rgba(245, 158, 11, 0.08);
    color: #d97706;
    border: 1px solid rgba(245, 158, 11, 0.15);
}

.status-risk {
    background: rgba(239, 68, 68, 0.08);
    color: #dc2626;
    border: 1px solid rgba(239, 68, 68, 0.15);
}

.status-undefined {
    background: rgba(107, 114, 128, 0.08);
    color: #4b5563;
    border: 1px solid rgba(107, 114, 128, 0.15);
}

.title {
    font-weight: 700;
    color: #0f172a;
    margin-top: 20px;
    margin-bottom: 8px;
    font-size: 14.5px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.title::before {
    content: "";
    width: 8px;
    height: 8px;
    background: #3b82f6;
    border-radius: 50%;
}

.text {
    color: #1e293b;
    line-height: 1.8;
    white-space: pre-wrap;
    word-break: break-word;
    background: #f8fafc;
    padding: 18px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    font-size: 13.5px;
}

.more-btn {
    color: #3b82f6;
    cursor: pointer;
    font-size: 12px;
    font-weight: 700;
    margin-top: 10px;
    display: inline-flex;
    padding: 6px 14px;
    border-radius: 99px;
    background: rgba(59, 130, 246, 0.08);
    border: 1px solid rgba(59, 130, 246, 0.15);
    transition: all 0.25s ease;
}

.more-btn:hover {
    color: #ffffff;
    background: #3b82f6;
    border-color: #3b82f6;
}

.date {
    font-size: 12px;
    color: #64748b;
    margin-top: 10px;
    font-weight: 600;
}

/* ========================= */
/* Responsive */
/* ========================= */

@media(max-width:768px){
    .report-container {
        width: 92%;
        margin-top: 120px;
    }

    .report-header {
        padding: 25px;
    }

    .report-title {
        font-size: 28px;
    }

    .summary-grid {
        grid-template-columns: 1fr;
    }

    .report-item {
        padding: 18px;
    }

    .status-badge {
        border-radius: 14px;
        display: block;
        line-height: 1.7;
    }
}

</style>

<?php

$pc_info_id = intval($_GET["pc_info_id"]);

$sql = "
SELECT * FROM live_report
WHERE pc_info_id='$pc_info_id'
ORDER BY id DESC
";

$query = mysqli_query($connect,$sql);

$data = [];

$normal=0;
$warning=0;
$risk=0;
$undefined=0;

while($row = mysqli_fetch_assoc($query))
{
    $data[] = $row;

    $status_val = isset($row['answer_status']) ? intval($row['answer_status']) : 0;
    if ($status_val <= 0) {
        $bot = mysqli_real_escape_string($connect, $row['bot_msg']);
        $q2 = mysqli_query($connect, "
            SELECT answer_status
            FROM cmd_Training
            WHERE answer LIKE '%$bot%'
            LIMIT 1
        ");
        $r2 = mysqli_fetch_assoc($q2);
        if($r2) {
            $status_val = intval($r2['answer_status']);
        } else {
            $status_val = 0; // Undefined
        }
    }

    if($status_val == 1) $normal++;
    else if($status_val == 2) $warning++;
    else if($status_val == 3) $risk++;
    else $undefined++;
}

$total = count($data);

$filter = isset($_GET['filter']) ? $_GET['filter'] : '';

?>

<div class="report-container">

<div class="report-header">
    <div class="report-title">AI Report Dashboard</div>
    <div class="report-subtitle">Click any chart card below to filter the report results</div>
</div>

<div class="summary-grid">

    <a href="?pc_info_id=<?php echo $pc_info_id; ?>" class="summary-card total-card">
        <div class="summary-icon">Σ</div>
        <div class="summary-number"><?php echo $total; ?></div>
        <div class="summary-label">Total Reports</div>
    </a>

    <a href="?pc_info_id=<?php echo $pc_info_id; ?>&filter=1" class="summary-card normal-card">
        <div class="summary-icon">✓</div>
        <div class="summary-number"><?php echo $normal; ?></div>
        <div class="summary-label">Normal</div>
    </a>

    <a href="?pc_info_id=<?php echo $pc_info_id; ?>&filter=2" class="summary-card warning-card">
        <div class="summary-icon">!</div>
        <div class="summary-number"><?php echo $warning; ?></div>
        <div class="summary-label">Warning</div>
    </a>

    <a href="?pc_info_id=<?php echo $pc_info_id; ?>&filter=3" class="summary-card risk-card">
        <div class="summary-icon">×</div>
        <div class="summary-number"><?php echo $risk; ?></div>
        <div class="summary-label">Risk</div>
    </a>

    <a href="?pc_info_id=<?php echo $pc_info_id; ?>&filter=0" class="summary-card undefined-card">
        <div class="summary-icon">?</div>
        <div class="summary-number"><?php echo $undefined; ?></div>
        <div class="summary-label">Undefined</div>
    </a>

</div>

<?php foreach($data as $row){ ?>

<?php

$status_val = isset($row['answer_status']) ? intval($row['answer_status']) : 0;
if ($status_val <= 0) {
    $bot = mysqli_real_escape_string($connect, $row['bot_msg']);
    $q2 = mysqli_query($connect, "
        SELECT answer_status
        FROM cmd_Training
        WHERE answer LIKE '%$bot%'
        LIMIT 1
    ");
    $r2 = mysqli_fetch_assoc($q2);
    if($r2) {
        $status_val = intval($r2['answer_status']);
    }
}

$status = "undefined";
$status_text = "Undefined";

if($status_val == 1){
    $status="normal";
    $status_text="Normal";
}
else if($status_val == 2){
    $status="warning";
    $status_text="Warning";
}
else if($status_val == 3){
    $status="risk";
    $status_text="Risk";
}

if($filter !== '')
{
    if($filter == '0')
    {
        if($status_val != 0) continue;
    }
    else
    {
        if($status_val != $filter) continue;
    }
}

$q = $row['user_msg'];
$a = $row['bot_msg'];

$short_q = mb_substr($q,0,100);
$short_a = mb_substr($a,0,100);

$long_q = mb_strlen($q)>100;
$long_a = mb_strlen($a)>100;

?>

<div class="report-item <?php echo $status; ?>">

    <div class="status-badge status-<?php echo $status; ?>">
        <?php echo $status_text; ?>
        ==> Command:
        <?php echo htmlspecialchars($row['this_command']); ?>
    </div>

    <div class="date">
        <?php echo $row['insert_datetime']; ?>
    </div>

    <div class="title">Question</div>

    <div class="text" id="q_<?php echo $row['id']; ?>">
        <?php echo htmlspecialchars($short_q); ?>
    </div>

    <?php if($long_q){ ?>

    <div class="more-btn"
    onclick='toggle(
        "q_<?php echo $row["id"]; ?>",
        <?php echo json_encode($q); ?>,
        <?php echo json_encode($short_q); ?>,
        this
    )'>
        Show More
    </div>

    <?php } ?>

    <div class="title">Answer</div>

    <div class="text" id="a_<?php echo $row['id']; ?>">
        <?php echo htmlspecialchars($short_a); ?>
    </div>

    <?php if($long_a){ ?>

    <div class="more-btn"
    onclick='toggle(
        "a_<?php echo $row["id"]; ?>",
        <?php echo json_encode($a); ?>,
        <?php echo json_encode($short_a); ?>,
        this
    )'>
        Show More
    </div>

    <?php } ?>

</div>

<?php } ?>

</div>

<script>

function toggle(id, full, shortText, btn)
{
    let el = document.getElementById(id);

    if(btn.innerHTML.trim() === "Show More")
    {
        el.textContent = full;
        btn.innerHTML = "Show Less";
    }
    else
    {
        el.textContent = shortText;
        btn.innerHTML = "Show More";
    }
}

</script>

<?php include "footer.php"; ?>