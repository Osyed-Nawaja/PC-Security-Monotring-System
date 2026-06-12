<?php
include "header.php";

if($_SESSION['user_type'] != 1)
{
	if(file_exists('index.php')) echo "<script> window.top.location.href = 'index.php';</script>";
	else if(file_exists('../index.php')) echo "<script> window.top.location.href = '../index.php';</script>";
	exit;
}
?>

<!-- Single Page Header start -->
<div class="container-fluid py-5"></div>
<!-- Single Page Header End -->

<div class="container-fluid py-5">
    <div class="container py-5">

<script>
function run_controller(element, action)
{
	var topic = $("[name='topic']").val();
	var description = $("[id='description']").val();

	var pass_data = new FormData();
	pass_data.append('action', action);
	pass_data.append('topic', topic);
	pass_data.append('description', description);

	var photo = $("#photo")[0].files[0];
	if (photo) {
		pass_data.append('photo', photo);
	}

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
		url: "contact_us_crud.php",
		data: pass_data,
		contentType: false,
		processData: false,
		success: function(response) {
			response = JSON.parse(response.trim());
			if(response.status == "ok")
			{
				$("#response-msg").css({color:"green"});
				$("#response-msg").text(response.contentMsg);	
				setTimeout(function(){ 
					if(action == 'add_row') window.history.back();
					else location.reload(); 
				}, 2000);
			}
			else if(response.status == "error")
			{
				$("#response-msg").css({color:"red"});
				$("#response-msg").text(response.contentMsg);	
			}
	 	}
	});
}
</script>

<?php
$action_function = "add_row";

if ($_GET['action'] == 'edit_row' || $_GET['action'] == 'view_data') 
{
	if (isset($_SERVER['HTTP_REFERER'])) 
	{
		$row_id = intval($_GET['row_id']);
		$sql = "SELECT * FROM contact_us WHERE id='$row_id'";
		$query = mysqli_query($connect, $sql);
		$row = mysqli_fetch_array($query);

		$topic = htmlspecialchars($row['topic']);
		$description = htmlspecialchars($row['description']);

	} 
	else {
		die("Error: Invalid request");
	}
}

if ($_GET['action'] == 'edit_row') 
{
	$action_function = "edit_row";
}
?>

<style>
.helper-card {
    max-width: 650px;
    margin: auto;
    background: #fff;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.08);
}

.helper-card h3 {
    text-align: center;
    font-weight: 600;
    color: #e67e22; /* برتقالي */
    margin-bottom: 25px;
}

.helper-card label, .helper-card td {
    font-weight: 600;
}

.helper-card input.form-control, 
.helper-card textarea.form-control {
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

#response-msg {
    font-weight: 600;
    margin-top: 15px;
    text-align: center;
}
</style>

<div class="helper-card">

    <div class="form-group mb-3">
        <label>Photo</label>
        <input type="file" id="photo" name="photo" class="form-control" accept="image/*" />
    </div>

    <div class="form-group mb-3">
        <label>Contact Type (e.g., Phone)</label>
        <input type="text" name="topic" class="form-control" required="required" 
               value='<?php echo isset($topic) ? $topic : ''; ?>' />
    </div>

    <div class="form-group mb-4">
        <label>Details</label>
        <textarea id="description" class="form-control" rows="5" placeholder="Enter details here..."><?php echo isset($description) ? $description : ''; ?></textarea>
    </div>

    <div class="text-center">
        <?php if($action_function == "edit_row"){ ?>
            <input type='hidden' id='row_id' value='<?php echo $row_id;?>' />
            <button class="main-btn" type='button' onclick="run_controller(this,'edit_row');">Save</button>
        <?php } else { ?>
            <button class="main-btn" type='button' onclick="run_controller(this,'add_row');">Add</button>
        <?php } ?>
    </div>

    <div id="response-msg"></div>

</div>

    </div>
</div>

<?php
include "footer.php";
?>
