<?php
include "header.php";

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 1) {
    echo "<script>window.top.location.href='../index.php';</script>";
    exit;
}

$fullcommand = "";
$row_id = 0;
$action_function = "add_row";

/* ========= Edit Mode ========= */
if (isset($_GET['action']) && $_GET['action'] == "edit_row" && isset($_GET['row_id'])) {
    $row_id = intval($_GET['row_id']);
    $query = mysqli_query($connect, "SELECT * FROM commands WHERE id='$row_id' LIMIT 1");

    if ($row = mysqli_fetch_assoc($query)) {
        $fullcommand = htmlspecialchars($row['fullcommand']);
        $action_function = "edit_row";
    }
}
?>

<!-- Single Page Header start -->
<div class="container-fluid py-5"></div>
<!-- Single Page Header End -->
<br>
<div class="container-fluid py-5">
<div class="command-card">

<h3 class="text-center mb-4">
<?php echo ($action_function == "edit_row") ? "Edit Command" : "Add Command"; ?>
</h3>

<script>
function run_controller(action){

    var fullcommand = $("[name='fullcommand']").val();

    if(fullcommand == '' || fullcommand.length < 2){
        alert("Please enter valid command text.");
        return;
    }

    var pass_data = {
        action: action,
        fullcommand: fullcommand
    };

    if(action == "edit_row"){
        pass_data.row_id = $("#row_id").val();
    }

    $.post("commands_crud.php", pass_data, function(response){
        response = JSON.parse(response.trim());

        if(response.status == "ok"){
            alert(response.contentMsg);
            window.location.href = "commands.php";
        } else {
            alert(response.contentMsg);
        }
    });
}
</script>

<style>
.command-card {
    max-width: 600px;
    margin: auto;
    background: #fff;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.08);
}

.command-card h3 {
    font-weight: 600;
    color: #e67e22; /* برتقالي دافئ */
}

.command-card label, .command-card td {
    font-weight: 600;
}

.command-card input.form-control {
    border-radius: 10px;
    padding: 10px;
}

.main-btn {
    background: linear-gradient(45deg, #ff8c42, #1a1a1a); /* برتقالي → أسود */
    color: #fff;
    font-weight: bold;
    padding: 10px 30px;
    border-radius: 30px;
    border: none;
    transition: 0.3s;
}

.main-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
}
</style>

<div class="form-group mb-3">
    <label>Command Text</label>
    <input type="text" name="fullcommand" class="form-control"
           value="<?php echo $fullcommand; ?>" required>
</div>

<div class="text-center mt-4">
<?php if($action_function == "edit_row"){ ?>
    <input type="hidden" id="row_id" value="<?php echo $row_id; ?>">
    <button class="main-btn" onclick="run_controller('edit_row')">
        Save Changes
    </button>
<?php } else { ?>
    <button class="main-btn" onclick="run_controller('add_row')">
        Add Command
    </button>
<?php } ?>
</div>

</div>
</div>

<?php include "footer.php"; ?>
