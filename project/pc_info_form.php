<?php
include "header.php";

if ($_SESSION['user_type'] != 1 && $_SESSION['user_type'] != 2) {
	if(file_exists('index.php')) echo "<script> window.top.location.href = 'index.php';</script>";
	else if(file_exists('../index.php')) echo "<script> window.top.location.href = '../index.php';</script>";
	exit;
}

    
/* ===========================
   جلب قائمة الأوامر
=========================== */
$users_list = [];
$users_query = mysqli_query($connect, "SELECT id, first_name FROM users ORDER BY first_name ASC");
while($cmd = mysqli_fetch_assoc($users_query)){
    $users_list[] = $cmd;
}

/* ===========================
   وضع التعديل
=========================== */
$action_function = "add_row";
$user_id_selected = 0;

if (isset($_GET['action']) && ($_GET['action'] == 'edit_row' || $_GET['action'] == 'view_data')) 
{
	if (isset($_SERVER['HTTP_REFERER'])) 
	{
		$row_id = intval($_GET['row_id']);
		$sql = "SELECT * FROM pc_info WHERE id='$row_id'";
		$query = mysqli_query($connect, $sql);
		$row = mysqli_fetch_array($query);

		$pc_name  = htmlspecialchars($row['pc_name']);
		$api_serial    = htmlspecialchars($row['api_serial']);
		$user_id_selected = $row['user_id'];
	} 
	else {
		die("Error: Invalid request");
	}
}

if (isset($_GET['action']) && $_GET['action'] == 'edit_row') 
{
	$action_function = "edit_row";
}
?>

<!-- مساحة علوية -->


<div class="container-fluid py-5"></div>

<div class="container py-5" dir="ltr">

<script>
function run_controller(element, action)
{
	var pc_name = $("[name='pc_name']").val();
	var api_serial = $("[name='api_serial']").val();

	
	if(api_serial == ''){
		alert('please generate api !!');
		return;
	}
	

	if(pc_name.trim() == ''){
		alert('Question is required');
		return;
	}

	var pass_data = new FormData();
	pass_data.append('action', action);
	pass_data.append('pc_name', pc_name);
	pass_data.append('api_serial', api_serial);


	if(action == 'edit_row')
	{
		var row_id = $("#row_id").val();
		if(row_id == 0 || row_id == '' || row_id === undefined)
		{
			alert('Error: Invalid record ID');
			return;
		}
		pass_data.append('row_id', row_id);
	}

	$.ajax({
		type: "POST",
		url: "pc_info_crud.php",
		data: pass_data,
		contentType: false,
		processData: false,
		success: function(response) {
			response = JSON.parse(response.trim());
			if(response.status == "ok")
			{
				$("#response-msg").removeClass().addClass("text-success fw-bold");
				$("#response-msg").text(response.contentMsg);	
				setTimeout(function(){ 
					location.href="pc_info.php"; 
				}, 1500);
			}
			else
			{
				$("#response-msg").removeClass().addClass("text-danger fw-bold");
				$("#response-msg").text(response.contentMsg);	
			}
	 	}
	});
}
</script>
<br>
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">

        <div class="card shadow-lg border-0 rounded-4">

            <div class="card-header bg-white text-dark rounded-top-4 text-center">
                <h5 class="mb-0">
                    <?php echo ($action_function == "edit_row") ? "Edit PC Info" : "Add PC Info"; ?>
                </h5>
            </div>

            <div class="card-body p-4">



                <!-- pc_name -->
                <div class="mb-3">
                    <label class="form-label fw-bold">PC Name</label>
                    <input type="text" name="pc_name" class="form-control"
                        value='<?php echo isset($pc_name) ? $pc_name : ''; ?>' />
                </div>

                <!-- api_serial -->
                <div class="mb-3">
                    <label class="form-label fw-bold">API Serial</label>

                    <div style="display:flex; gap:10px;">
                        <input type="text" id="api_serial" name="api_serial" class="form-control"
                            value="<?php echo isset($api_serial) ? $api_serial : ''; ?>" readonly disabled/>

                        <button type="button" class="btn btn-secondary" onclick="generateSerial()">
                            Generate
                        </button>
                    </div>
                </div>

                <script>
                function generateSerial() {
                    function randomPart() {
                        return Math.random().toString(36).substring(2,6).toUpperCase();
                    }

                    let serial = "API-" + randomPart() + "-" + randomPart();
                    document.getElementById("api_serial").value = serial;
                }
                </script>
                <!-- Hidden ID -->
                <?php if($action_function == "edit_row") { ?>
                    <input type='hidden' id='row_id' value='<?php echo $row_id;?>' />
                <?php } ?>

                <!-- Button -->
                <div class="d-grid">
                    <button class="btn bg-secondary text-white btn-lg rounded-3"
                        type='button'
                        onclick="run_controller(this,'<?php echo $action_function; ?>');">
                        <?php echo ($action_function == "edit_row") ? "Save Changes" : "Add PC Info"; ?>
                    </button>
                </div>

                <!-- Response -->
                <div class="text-center mt-3">
                    <div id="response-msg"></div>
                </div>

            </div>
        </div>

    </div>
</div>

</div>

<?php
include "footer.php";
?>
