<?php
include "header.php";

if ($_SESSION['user_type'] != 1) {
    if (file_exists('../index.php')) echo "<script> window.top.location.href = '../index.php';</script>";
    else if (file_exists('../../index.php')) echo "<script> window.top.location.href = '../../index.php';</script>";
    exit;
}
?>

<!-- Single Page Header start -->
<div class="container-fluid py-5"></div>
<!-- Single Page Header End -->

<!-- Main Slider Page Start -->
<div class="container-fluid py-5">
    <div class="container py-5" dir="ltr">

<script>
function delete_row_fun(element, action, row_id) {
    var ok = confirm("Are you sure you want to delete this record?");
    if (!ok) return;

    var pass_data = {
        'action': action,
        'row_id': row_id
    };

    $.ajax({
        type: "POST",
        url: "main_slider_crud.php",
        data: pass_data,
        success: function(response) {
            response = JSON.parse(response.trim());
            if (response.status == "ok") {
                $(element).closest('tr').fadeOut('slow');
            } else if (response.status == "error") {
                alert(response.contentMsg);
            }
        }
    });
}
</script>

<?php 
$sql = "SELECT 
            main_slider.id,
            main_slider.img
        FROM main_slider 
        WHERE 1  
        ORDER BY main_slider.id DESC";

$query = mysqli_query($connect, $sql);
?>

<!-- Add Button -->
<div class="text-center mb-4">
    <a class="btn bg-secondary text-white" 
       href="main_slider_form.php?action=add_row">
       Add Slider Image
    </a>
</div>

<!-- Table -->
<table class="table table-bordered table-hover" dir="ltr">
    <thead>
        <tr class="text-center">
            <th width="10%">#</th>
            <th width="50%">Image</th>
            <th width="20%">Edit</th>
            <th width="20%">Delete</th>
        </tr>
    </thead>

    <tbody>
    <?php
    $row_number = 0;

    while ($row = mysqli_fetch_array($query)) {
        $row_number++;
        $id = $row['id'];
    ?>

        <tr>
            <td class="text-center"><?php echo $row_number; ?></td>

            <td class="text-center">
                <?php if ($row['img']) { ?>
                    <img 
                        src="uploads/<?php echo $row['img']; ?>" 
                        style="width:150px; height:80px; border-radius:8px; object-fit:cover;" 
                        alt="Slider Image"
                    />
                <?php } ?>
            </td>

            <td class="text-center">
                <a href="main_slider_form.php?action=edit_row&row_id=<?php echo $id; ?>" title="Edit">
                    <img width="28" src="assets/icons/update.png" alt="Edit" />
                </a>
            </td>

            <td class="text-center">
                <a onclick="delete_row_fun(this,'cancel_row',<?php echo $id; ?>)" title="Delete" style="cursor:pointer;">
                    <img width="28" src="assets/icons/delete.png" alt="Delete" />
                </a>
            </td>
        </tr>

    <?php } ?>
    </tbody>
</table>

    </div>
</div>
<!-- Main Slider Page End -->

<?php
include "footer.php";
?>