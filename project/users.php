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

<!-- Users Page Start -->
<div class="container-fluid py-5">
    <div class="container py-5" dir="ltr">
        
<?php
$where_user_type = "";
if(is_numeric($_GET['user_type'])) {
  $where_user_type = " AND user_type=" . intval($_GET['user_type']);  
}
?>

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
		url: "users_crud.php",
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
<a class="btn bg-secondary text-white" href="users_form.php?action=add_row&country_id=<?php echo $country_id;?>">
	Add User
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
<div class="role-buttons">
  <a href="?user_type=all" class="btn-role">All</a>
  <a href="?user_type=1" class="btn-role">Admins</a>
  <a href="?user_type=2" class="btn-role">Participant</a>
</div>

<script>
// Highlight active button automatically
const params = new URLSearchParams(window.location.search);
const role = params.get("user_type") || "all";
document
  .querySelectorAll(".role-buttons a")
  .forEach(a => {
    if (a.href.includes("user_type=" + role)) {
      a.classList.add("active");
    }
  });
</script>



<table class="table" dir="ltr" style="font-size:0.9em;text-align:center">
    <tr>
        <th width="3%"></th>
        <th width="7%">Image</th>
        <th width="16%">First Name</th>
        <th width="16%">Phone</th>
        <th width="11%">Account Type</th>
        <th width="12%">Country</th>
        <th width="16%">Address</th>
        <th width="4%">Edit</th>
        <th width="4%">Delete</th>
    </tr>
    <?php
	$sql = "SELECT 
		users.id,
		users.first_name,
		users.last_name,
		users.img,
		users.phone,
		users.address,
		users.user_type,
		country.name as country_name 
		FROM users 
		LEFT JOIN country ON users.country_id=country.id   
		WHERE 1  
		$where_user_type
		AND users.archivedIt=0 
		ORDER BY users.id DESC";
		
    $query = mysqli_query($connect, $sql);
    $row_number = 0;
    while ($row = mysqli_fetch_array($query)) {
        $id = $row['id'];
        $row_number++;
        $users_id = $row['id'];
        ?>
        <tr>
            <td><?php echo $row_number; ?></td>
            <td>
				<?php if($row['img']) { ?>
					<img src="uploads/<?php echo $row['img']; ?>" style="width:77px;border-radius:5px;" />
				<?php } ?>
			</td>
            <td ><a style="color:#00f;" href="show_profile.php?user_id=<?php echo $users_id;?>"><?php echo $row['first_name']." ".$row['last_name']."</a>";?></td>
            <td><?php echo $row['phone']; ?></td>
            <td>
				<?php 
                    $roles = [
                        1 => "<span style='color:#1a73e8'>Admin</span>",     

                        2 => "<span style='color:#000000'>Participant</span>"
                    ];

					echo isset($roles[$row['user_type']]) ? $roles[$row['user_type']] : "Unknown";
				?>
			</td>
            <td><span style="color:#555;font-weight:bold;"><?php echo $row['country_name']; ?></span></td>
            <td><?php echo $row['address']; ?></td>
            <td><a title="Edit" href="users_form.php?action=edit_row&row_id=<?php echo $id; ?>"><img width=28 src="assets/icons/update.png" title="Edit User"/></a></td>
            <td><a onclick="delete_row_fun(this,'cancel_row',<?php echo $id; ?>)" title="Delete"><img width=28 src="assets/icons/delete.png" title="Delete User"/></a></td>
        </tr>
    <?php 
    }
     ?>
</table>
    </div>
</div>

<?php include "footer.php"; ?>

