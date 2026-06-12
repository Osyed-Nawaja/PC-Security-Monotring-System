<?php
include "header.php";

if ($_SESSION['user_type'] != 1 && $_SESSION['user_type'] != 2) {
    if (file_exists('../index.php')) echo "<script> window.top.location.href = '../index.php';</script>";
    else if (file_exists('../../index.php')) echo "<script> window.top.location.href = '../../index.php';</script>";
    exit;
}
?>

<!-- Single Page Header start -->
<div class="container-fluid py-5"></div>
<!-- Single Page Header End -->

<!-- Site Helper Page Start -->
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
        url: "site_helper_crud.php",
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
            id,
            topic,
            description,
            photo
        FROM site_helper 
        WHERE 1  
        ORDER BY id DESC";

$query = mysqli_query($connect, $sql);
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="alert alert-info border-0 shadow-sm" style="background: rgba(13, 110, 253, 0.08); border-left: 4px solid #0d6efd !important;">
            <h5 class="fw-bold mb-2 text-primary"><i class="fas fa-info-circle me-2"></i> How can we help?</h5>
            <p class="mb-0 text-dark">This section is designed to help you understand technical terms used on this website. For example, if you don't know what the <strong>Serial Number</strong> or API Key is, you can read the detailed descriptions below to guide you!</p>
        </div>
    </div>
</div>

<!-- Add Button -->
<?php if($_SESSION['user_type'] == 1) { ?>
<div class="text-center mb-4">
    <a class="btn bg-secondary text-white" 
       href="site_helper_form.php?action=add_row">
       Add Site Helper
    </a>
</div>
<?php } ?>

<!-- Table -->
<table class="table table-bordered table-hover" dir="ltr">
    <thead>
        <tr class="text-center">
            <th width="30%">Topic</th>
            <th width="<?php echo ($_SESSION['user_type'] == 1) ? '50%' : '70%'; ?>">Description</th>
            <?php if($_SESSION['user_type'] == 1) { ?>
            <th width="10%">Edit</th>
            <th width="10%">Delete</th>
            <?php } ?>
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
            <td class="text-center fw-bold" style="color: var(--primary); font-size: 1.1rem; vertical-align: middle;">
                <?php echo htmlspecialchars($row['topic']); ?>
            </td>
            
            <td style="line-height: 1.7; vertical-align: middle;">
                <?php echo nl2br(htmlspecialchars($row['description'])); ?>
            </td>

            <?php if($_SESSION['user_type'] == 1) { ?>
            <td class="text-center" style="vertical-align: middle;">
                <a href="site_helper_form.php?action=edit_row&row_id=<?php echo $id; ?>" title="Edit">
                    <img width="28" src="assets/icons/update.png" alt="Edit" />
                </a>
            </td>

            <td class="text-center" style="vertical-align: middle;">
                <a onclick="delete_row_fun(this,'cancel_row',<?php echo $id; ?>)" title="Delete" style="cursor:pointer;">
                    <img width="28" src="assets/icons/delete.png" alt="Delete" />
                </a>
            </td>
            <?php } ?>
        </tr>

    <?php } ?>
    </tbody>
</table>

    </div>
</div>
<!-- Site Helper Page End -->

<?php
include "footer.php";
?>
