<?php 
include "header.php";

if ($_SESSION['user_type'] != 1) {
    if (file_exists('../index.php')) echo "<script> window.top.location.href = '../index.php';</script>";
    else if (file_exists('../../index.php')) echo "<script> window.top.location.href = '../../index.php';</script>";
    exit;
}

$action = $_GET['action'];
$row_id = 0;
$topic = "";
$description = "";
$photo = "";

if ($action == 'edit_row') {
    $row_id = $_GET['row_id'];
    $query = mysqli_query($connect, "SELECT * FROM site_helper WHERE id='$row_id'");
    if ($row = mysqli_fetch_array($query)) {
        $topic = $row['topic'];
        $description = $row['description'];
    }
}
?>

<!-- Single Page Header start -->
<div class="container-fluid py-5"></div>
<!-- Single Page Header End -->

<div class="container-fluid py-5">
    <div class="container py-5" dir="ltr">
        
        <script>
        function check_input(e) {
            e.preventDefault();

            var form = $('#add_form')[0];
            var pass_data = new FormData(form);

            $.ajax({
                type: "POST",
                url: "site_helper_crud.php",
                data: pass_data,
                processData: false,
                contentType: false,
                success: function(response) {
                    response = JSON.parse(response.trim());
                    if (response.status == "ok") {
                        window.location.href = "site_helper.php";
                    } else if (response.status == "error") {
                        alert(response.contentMsg);
                    }
                }
            });
        }
        </script>

        <form id="add_form" onsubmit="check_input(event)" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo $action; ?>">
            <input type="hidden" name="row_id" value="<?php echo $row_id; ?>">

            <div class="row g-4 justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-6">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-secondary text-white text-center py-3">
                            <h4 class="mb-0 text-white"><?php echo ($action == 'add_row') ? 'Add Site Helper' : 'Edit Site Helper'; ?></h4>
                        </div>
                        <div class="card-body p-4">
                            
                            <!-- Topic -->
                            <div class="mb-4">
                                <label class="form-label" style="font-weight:bold;">Topic</label>
                                <input type="text" class="form-control" name="topic" value="<?php echo htmlspecialchars($topic); ?>" required>
                            </div>

                            <!-- Description -->
                            <div class="mb-4">
                                <label class="form-label" style="font-weight:bold;">Description</label>
                                <textarea class="form-control" name="description" rows="5" required><?php echo htmlspecialchars($description); ?></textarea>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" class="btn bg-secondary text-white px-5 py-2">
                                    Save
                                </button>
                                <a href="site_helper.php" class="btn btn-outline-secondary px-4 py-2 ms-2">
                                    Cancel
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </form>

    </div>
</div>

<?php
include "footer.php";
?>
