<?php
include "header.php";

if($_SESSION['user_type'] != 1) {
	if(file_exists('../index.php')) echo "<script> window.top.location.href = '../index.php';</script>";
	else if(file_exists('../../index.php')) echo "<script> window.top.location.href = '../../index.php';</script>";
	exit;
}
?>




<!-- Single Page Header start -->
<div class="container-fluid page-header py-5">
    <h1 class="text-center display-6" style="color: var(--text-main); font-weight: 800;">Request Change Password</h1>
</div>
<!-- Single Page Header End -->

<br>

<script>
function done(element, row_id) {

	var pass_data = {
		'action': 'password_changed',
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
<!-- Contact Start -->
<div class="container-fluid contact ">
    <div class="container ">
        <div class="p-1 rounded">

<table class="table" dir="ltr" style="font-size:0.9em;text-align:center">
    <tr>
        <th width="3%"></th>
        <th width="7%">Image</th>
        <th width="16%">First Name</th>
        <th width="16%">Phone</th>
        <th width="8%">Account Type</th>
        <th width="12%">Country</th>
        <th width="16%">Address</th>
        <th width="4%">Edit</th>
        <th width="4%">Done</th>

    </tr>
    <?php
	$sql = "SELECT 
	  forget_password.id as id,
		users.id as user_id,
		users.first_name,
		users.last_name,
		users.img,
		users.phone,
		users.address,
		users.user_type,
		country.name as country_name 
		FROM forget_password
		LEFT JOIN users ON users.id = forget_password.user_id
		LEFT JOIN country ON users.country_id=country.id   
		WHERE 1  
		AND changed_done=0
		ORDER BY forget_password.id DESC";
		
    $query = mysqli_query($connect, $sql);
    $row_number = 0;
    while ($row = mysqli_fetch_array($query)) {
        $id = $row['id'];
        $row_number++;
        $users_id = $row['user_id'];
        ?>
        <tr>
            <td><?php echo $row_number; ?></td>
            <td>
				<?php if($row['img']) { ?>
					<img src="uploads/<?php echo $row['img']; ?>" style="width:77px;border-radius:5px;" />
				<?php } ?>
			</td>
            <td ><a href="show_profile.php?user_id=<?php echo $users_id;?>"><?php echo $row['first_name']." ".$row['last_name']; ?></a></td>
            <td><?php echo $row['phone']; ?></td>
            <td>
				<?php 
                    $roles = [
                        1 => "<span style='color:#000000'>Admin</span>",     // أسود
                        2 => "<span style='color:#1a73e8'>Seller</span>",    // أزرق
                        3 => "<span style='color:#0a8f08'>Buyer</span>",     // أخضر
                        4 => "<span style='color:#d93025'>Courier</span>"    // أحمر
                    ];

					echo isset($roles[$row['user_type']]) ? $roles[$row['user_type']] : "Unknown";
				?>
			</td>
            <td><span style="color:#555;font-weight:bold;"><?php echo $row['country_name']; ?></span></td>
            <td><?php echo $row['address']; ?></td>
            <td><a title="Edit" href="users_form.php?action=edit_row&row_id=<?php echo $users_id; ?>"><img width=28 src="assets/icons/change_password.png" title="Edit User"/></a></td>
            <td><a onclick="done(this,<?php echo $id; ?>)" title="Done"><img width=28 src="assets/icons/done.png" title="Done"/></a></td>
        </tr>
    <?php 
    }
     ?>
</table>
    </div>
</div>
</div>
<?php include "footer.php"; ?>

