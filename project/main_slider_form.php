<?php
include "header.php";

if($_SESSION['user_type']!=1) {
    if(file_exists('../index.php')) echo "<script> window.top.location.href = '../index.php';</script>";
    else if(file_exists('../../index.php')) echo "<script> window.top.location.href = '../../index.php';</script>";
    exit;
}
?>

<!-- Single Page Header start -->
<div class="container-fluid py-5" style="background-color:#f7f9f7;"></div>
<!-- Single Page Header End -->

<!-- Head Image Management Page Start -->
<div class="container-fluid py-5" style="background-color:#f0f8e8;">
    <div class="container py-5" dir="ltr">

<script>
function run_controller(element, action) {
    var topic = $("[name='topic']").val();
    var img_file = $("[name='img']")[0].files[0];

    var pass_data = new FormData();
    pass_data.append('action', action);
    pass_data.append('topic', topic);
    if(img_file) pass_data.append('img', img_file);

    if(action == 'edit_row') {
        var row_id = $("#row_id").val();
        if(!row_id || row_id === '0') {
            alert('Error: Invalid record ID');
            return;
        }
        pass_data.append('row_id', row_id);
    }

    $.ajax({
        type: "POST",
        url: "main_slider_crud.php",
        data: pass_data,
        contentType: false,
        processData: false,
        success: function(response) {
            response = JSON.parse(response.trim());
            if(response.status == "ok") {
                $("#response-msg").css({color:"green"});
                $("#response-msg").text(response.contentMsg);    
                setTimeout(function(){ 
                    if(action=='add_row') window.history.back();
                    else location.reload(); 
                }, 2000);
            } else if(response.status == "error") {
                $("#response-msg").css({color:"red"});
                $("#response-msg").text(response.contentMsg);    
            }
        }
    });
}
</script>

<?php
$action_function = "add_row";
$element_image = '<img src="assets/img/empty.png" style="max-width:100px;max-height:100px;"/>';

if(isset($_GET['action']) && ($_GET['action']=='edit_row' || $_GET['action']=='view_data')) {
    if(isset($_SERVER['HTTP_REFERER'])) {
        $row_id = intval($_GET['row_id']);
        $sql = "SELECT * FROM main_slider WHERE id='$row_id'";
        $query = mysqli_query($connect, $sql);
        $row = mysqli_fetch_array($query);

        $topic = htmlspecialchars($row['topic']);
        $img = htmlspecialchars($row['img']);
        $src = "uploads/$img";
        if(!file_exists($src) || is_dir($src)) {
            $src = 'assets/img/empty.png';
        }
        $element_image = '<img src="'.$src.'" style="max-width:100px;max-height:100px; border-radius:5px;" />';
    } else {
        die("Error: Invalid request");
    }
}

if(isset($_GET['action']) && $_GET['action']=='edit_row') {
    $action_function = "edit_row";
}
?>

<!-- ======= التصميم الجديد ======= -->
<style>

body{
    background:#f8fafc;
}

/* Main Card */

.slider-card{
    max-width:750px;
    margin:auto;
    background:rgba(255,255,255,.9);
    backdrop-filter:blur(20px);
    border-radius:24px;
    padding:40px;
    box-shadow:
        0 10px 40px rgba(0,0,0,.08);
    border:1px solid rgba(255,255,255,.3);
}

/* Header */

.form-header{
    text-align:center;
    margin-bottom:35px;
}

.form-icon{
    width:80px;
    height:80px;
    background:linear-gradient(
        135deg,
        #3b82f6,
        #2563eb
    );
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:50%;
    font-size:32px;
    margin:auto auto 15px;
}

.form-title{
    font-size:2rem;
    font-weight:700;
    color:#0f172a;
}

.form-subtitle{
    color:#64748b;
}

/* Inputs */

.form-group{
    margin-bottom:22px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
    color:#334155;
}

.form-control{
    border-radius:14px;
    border:1px solid #e2e8f0;
    padding:14px 18px;
    transition:.3s;
}

.form-control:focus{
    border-color:#3b82f6;
    box-shadow:0 0 0 4px rgba(59,130,246,.15);
}

/* Upload Box */

.upload-box{
    border:2px dashed #cbd5e1;
    border-radius:18px;
    padding:25px;
    text-align:center;
    background:#f8fafc;
}

.upload-box:hover{
    border-color:#3b82f6;
}

.upload-box input{
    margin-top:10px;
}

.preview-image{
    margin-top:20px;
}

.preview-image img{
    max-width:250px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,.12);
}

/* Button */

.main-btn{
    background:linear-gradient(
        135deg,
        #3b82f6,
        #2563eb
    );
    color:#fff;
    border:none;
    padding:14px 35px;
    border-radius:14px;
    font-weight:600;
    transition:.3s;
}

.main-btn:hover{
    transform:translateY(-3px);
    box-shadow:0 12px 30px rgba(37,99,235,.35);
}

/* Messages */

#response-msg{
    margin-top:20px;
    font-weight:600;
    padding:12px;
    border-radius:10px;
}

</style>
</style>

<div class="slider-card">

    <h3 class="text-center">
        <?php echo ($action_function=="edit_row") ? "Edit Slider" : "Add Slider"; ?>
    </h3>

    <div class="form-group mb-3">
        <label>Title</label>
        <input type="text" name="topic" class="form-control"
               required="required"
               value="<?php echo isset($topic) ? $topic : ''; ?>" />
    </div>

    <div class="form-group mb-4">
        <label>Image</label>
        <input type="file" name="img" class="form-control-file"/>
        <?php echo $element_image; ?>
        <input type="hidden" name="oldimg"
               value="<?php echo isset($img) ? $img : ''; ?>" />
    </div>

    <div class="text-center mb-3">
        <?php if($action_function=="edit_row") { ?>
            <input type="hidden" id="row_id"
                   value="<?php echo $row_id; ?>" />
            <button class="main-btn"
                    onclick="run_controller(this,'edit_row');">
                Save Changes
            </button>
        <?php } else { ?>
            <button class="main-btn"
                    onclick="run_controller(this,'add_row');">
                Add Item
            </button>
        <?php } ?>
    </div>

    <div class="text-center">
        <div id="response-msg"></div>
    </div>

</div>
<!-- ======= نهاية التصميم ======= -->

    </div>
</div>

<?php
include "footer.php";
?>
