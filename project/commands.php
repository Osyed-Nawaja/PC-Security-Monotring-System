<?php
include "header.php";

if($_SESSION['user_type'] != 1) {
	if(file_exists('../index.php')) echo "<script> window.top.location.href = '../index.php';</script>";
	else if(file_exists('../../index.php')) echo "<script> window.top.location.href = '../../index.php';</script>";
	exit;
}
?>
<!-- Single Page Header start -->
<div class="container-fluid py-5"></div>
<!-- Single Page Header End -->

<!-- Commands Page Start -->
<div class="container-fluid py-5">
    <div class="container py-5" dir="ltr">
        


<script>
function delete_row_fun(element, action, row_id) {
	var ok = confirm("Are you sure you want to delete this record?");
	if(!ok) return;
	
	var pass_data = {
		'action': action,
		'row_id': row_id,
	}

	$.ajax({
		type: "POST",
		url: "commands_crud.php",
		data: pass_data,
		success: function(response) {
			response = JSON.parse(response.trim());
			if(response.status == "ok") {
				$(element).parent().parent().fadeOut('slow');
			}
			else if(response.status == "error") {
				alert(response.contentMsg);
			}
	 	}
	});
}
</script>

<br>
<center>
<a class="btn bg-secondary text-white" href="commands_form.php?action=add_row">
	Add Command
</a>
</center>

<style>
.role-buttons {
  text-align: center;
  margin-bottom: 20px;
}

.role-buttons a {
  display: inline-block;
  margin: 6px;
  padding: 10px 22px;
  border-radius: 30px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s ease;
  border: 1px solid #e2e8f0;
  color: #475569;
  background: #ffffff;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.role-buttons a:hover {
  background: linear-gradient(135deg, #3b82f6, #4f46e5);
  color: #fff;
  box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
  transform: translateY(-2px);
  border-color: transparent;
}

.role-buttons a.active {
  background: linear-gradient(135deg, #3b82f6, #4f46e5);
  color: #fff;
  box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
  border-color: transparent;
}
</style>



<br><br>

<table class="table" dir="ltr" style="font-size:0.9em;text-align:center">
    <tr>
        <th width="3%"></th>
        <th width="20%">Command</th>
        <th width="4%">Edit</th>
        <th width="4%">Delete</th>
    </tr>
    <?php
    $sql = "SELECT id, fullcommand 
            FROM commands 
            WHERE 1 
            AND archivedIt=0 
            ORDER BY id DESC";
            
    $query = mysqli_query($connect, $sql);
    $row_number = 0;

    while ($row = mysqli_fetch_array($query)) {
        $row_number++;
        $id=$row['id'];
        ?>
        <tr>
            <td><?php echo $row_number; ?></td>
            <td><?php echo $row['fullcommand']; ?></td>
            <td><a title="Edit" href="commands_form.php?action=edit_row&row_id=<?php echo $id; ?>"><img width=28 src="assets/icons/update.png" title="Edit Command"/></a></td>
            <td><a onclick="delete_row_fun(this,'cancel_row',<?php echo $id; ?>)" title="Delete"><img width=28 src="assets/icons/delete.png" title="Delete Command"/></a></td>
        </tr>
    <?php } ?>
</table>
    </div>
</div>

<?php include "footer.php"; ?>

