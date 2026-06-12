<?php
include "header.php";

if($_SESSION['user_type'] != 1) {
    if(file_exists('index.php')) echo "<script> window.top.location.href = 'index.php';</script>";
    else if(file_exists('../index.php')) echo "<script> window.top.location.href = '../index.php';</script>";
    exit;
}
?>

<!-- Header Space -->
<div class="container-fluid py-5"></div>

<style>

.helper-container{
    background:#ffffff;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 35px rgba(0,0,0,.08);
}

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    flex-wrap:wrap;
}

.page-title{
    font-size:2rem;
    font-weight:700;
    color:#0f172a;
}

.page-subtitle{
    color:#64748b;
    margin-top:5px;
}

.add-btn{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    border:none;
    color:white !important;
    border-radius:12px;
    padding:12px 24px;
    font-weight:600;
    transition:.3s;
    text-decoration:none;
}

.add-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(59,130,246,.35);
}

.table-wrapper{
    overflow-x:auto;
}

.modern-table{
    width:100%;
    border-collapse:separate;
    border-spacing:0;
}

.modern-table thead tr{
    background:#0f172a;
}

.modern-table th{
    color:white;
    padding:18px;
    text-align:center;
    border:none;
}

.modern-table th:first-child{
    border-top-left-radius:12px;
}

.modern-table th:last-child{
    border-top-right-radius:12px;
}

.modern-table td{
    padding:18px;
    border-bottom:1px solid #e2e8f0;
    vertical-align:middle;
}

.modern-table tbody tr{
    transition:.3s;
}

.modern-table tbody tr:hover{
    background:#f8fafc;
}

.row-number{
    background:#3b82f6;
    color:white;
    padding:6px 12px;
    border-radius:50px;
    font-weight:600;
}

.topic-title{
    font-weight:600;
    color:#0f172a;
}

.description-box{
    color:#475569;
    line-height:1.7;
    max-width:700px;
}

.action-btn{
    width:40px;
    height:40px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    border-radius:10px;
    transition:.3s;
    cursor:pointer;
}

.edit-btn{
    background:#eff6ff;
}

.edit-btn:hover{
    background:#3b82f6;
}

.delete-btn{
    background:#fef2f2;
}

.delete-btn:hover{
    background:#ef4444;
}

.edit-btn:hover img,
.delete-btn:hover img{
    filter:brightness(0) invert(1);
}

.stats-card{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    color:white;
    border-radius:16px;
    padding:20px;
    margin-bottom:25px;
}

.stats-number{
    font-size:2rem;
    font-weight:700;
}

</style>

<script>
function delete_row_crud(element, action, row_id)
{
    var ok = confirm("Are you sure you want to delete this record?");
    if(!ok) return;

    $.ajax({
        type: "POST",
        url: "contact_us_crud.php",
        data:{
            action:action,
            row_id:row_id
        },
        success:function(response){

            response = JSON.parse(response.trim());

            if(response.status=="ok")
            {
                $(element).closest('tr').fadeOut();
            }
            else
            {
                alert(response.contentMsg);
            }
        }
    });
}
</script>

<?php

$sql = "
SELECT
    contact_us.id,
    contact_us.topic,
    contact_us.description,
    contact_us.photo
FROM contact_us
ORDER BY contact_us.id DESC
";

$query = mysqli_query($connect,$sql);

$total_rows = mysqli_num_rows($query);

?>

<div class="container-fluid py-5">
    <div class="container">

        <div class="stats-card">
            <div class="stats-number">
                <?php echo $total_rows; ?>
            </div>
            <div>
                Total Contact Information
            </div>
        </div>

        <div class="helper-container">

            <div class="page-header">

                <div>
                    <h2 class="page-title">
                        <i class="fas fa-address-book me-2"></i>
                        Contact Us Management
                    </h2>

                    <div class="page-subtitle">
                        Manage contact information like address, phone, and email.
                    </div>
                </div>

                <a class="add-btn"
                   href="contact_us_form.php?action=add_row">
                    <i class="fas fa-plus me-2"></i>
                    Add Contact Info
                </a>

            </div>

            <div class="table-wrapper">

                <table class="modern-table">

                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="10%">Photo</th>
                            <th width="20%">Type (e.g., Phone)</th>
                            <th>Details</th>
                            <th width="8%">Edit</th>
                            <th width="8%">Delete</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php

                    $row_number = 0;

                    while($row = mysqli_fetch_array($query))
                    {
                        $row_number++;

                        $id = $row['id'];
                        $topic = htmlspecialchars($row['topic']);
                        $description = nl2br(htmlspecialchars($row['description']));
                        $photo = $row['photo'] ? "uploads/" . htmlspecialchars($row['photo']) : "";
                    ?>

                        <tr>

                            <td class="text-center">
                                <span class="row-number">
                                    <?php echo $row_number; ?>
                                </span>
                            </td>

                            <td class="text-center">
                                <?php if($photo){ ?>
                                    <img src="<?php echo $photo; ?>" style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                                <?php } else { ?>
                                    <div style="width: 45px; height: 45px; border-radius: 50%; background: #e2e8f0; display: flex; align-items: center; justify-content: center; margin: auto;">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                <?php } ?>
                            </td>

                            <td>
                                <div class="topic-title">
                                    <?php echo $topic; ?>
                                </div>
                            </td>

                            <td>
                                <div class="description-box">
                                    <?php echo $description; ?>
                                </div>
                            </td>

                            <td class="text-center">

                                <a class="action-btn edit-btn"
                                   href="contact_us_form.php?action=edit_row&row_id=<?php echo $id; ?>">

                                    <img width="18"
                                         src="assets/icons/update.png"
                                         alt="Edit">

                                </a>

                            </td>

                            <td class="text-center">

                                <a class="action-btn delete-btn"
                                   onclick="delete_row_crud(this,'cancel_row',<?php echo $id; ?>)">

                                    <img width="18"
                                         src="assets/icons/delete.png"
                                         alt="Delete">

                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>
</div>

<?php
include "footer.php";
?>