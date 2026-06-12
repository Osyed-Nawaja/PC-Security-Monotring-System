<?php
include "header.php";

if ($_SESSION['user_type'] != 1) {
    if (file_exists('../index.php')) echo "<script> window.top.location.href = '../index.php';</script>";
    else if (file_exists('../../index.php')) echo "<script> window.top.location.href = '../../index.php';</script>";
    exit;
}
?>

<!-- Country Management Page -->
<div class="container-fluid py-5">
    <div class="container py-5" dir="ltr">
    </div>
</div>

<center>
<div class="container-fluid py-1">
    <div class="container py-1" dir="ltr">
<!-- Add Button moved to the LEFT -->
<div class="">
    <a href="country_form.php" class="btn bg-secondary text-white">
        Add Country
    </a>
</div>

<table class="table " style="max-width:600px;">
    <tr c>
        <th width=5%>#</th>
        <th>Country Name</th>
        <th width=5%>Edit</th>
        <th width=5%>Delete</th>
    </tr>

    <?php
    $sql = "SELECT * FROM country WHERE archivedIt=0 ORDER BY country.id DESC";
    $query = mysqli_query($connect, $sql);
    $row_number = 0;

    while ($row = mysqli_fetch_array($query)) {
        $row_number++;
        $id = $row['id'];
        $country_name = htmlspecialchars($row['name']);
        $sort = intval($row['sort']);
    ?>
        <tr>
            <td><?php echo $row_number; ?></td>
            <td><span class="city-name"><?php echo $country_name; ?></span></td>
            <td>
                <a href="country_form.php?action=update_form&country_id=<?php echo $id; ?>">
                    <img width="28" src="assets/icons/update.png" title="Edit city information" />
                </a>
            </td>
            <td>
                <a href="country_crud.php?action=_DELETE_DATA_&country_id=<?php echo $id; ?>"
                    onclick="return confirm('Are you sure you want to delete this record?')">
                    <img width="28" src="assets/icons/delete.png" title="Delete city" />
                </a>
            </td>
        </tr>
    <?php } ?>
</table>
    </div>
</div>

<?php include "footer.php"; ?>
