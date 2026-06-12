<?php
include "header.php";

if($_SESSION['user_type'] != 1 && $_SESSION['user_type'] != 2 ) {
    if(file_exists('index.php')) echo "<script> window.top.location.href = 'index.php';</script>";
    else if(file_exists('../index.php')) echo "<script> window.top.location.href = '../index.php';</script>";
    exit;
}
?>

<div class="container py-5 mt-4">
    <div class="card p-4 p-md-5">

        <!-- Page Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h3 class="fw-bold mb-1" style="color: var(--text-main);">Managed Devices</h3>
                <p class="text-muted small mb-0">View registered computers, access reports, and monitor security status keys</p>
            </div>
            <div>
                <a class="btn btn-primary" href="pc_info_form.php?action=add_row">
                    <i class="fas fa-plus-circle me-1"></i> Add Managed Device
                </a>
            </div>
        </div>

        <?php
        // Get users list for admin selection
        $users_query = mysqli_query($connect, "
            SELECT id, first_name, last_name
            FROM users
            WHERE archivedIt = 0
            ORDER BY first_name ASC
        ");
        ?>

        <!-- Search Form -->
        <form method="GET" class="mb-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" name="search" class="form-control"
                               placeholder="Search device name, API serial..."
                               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                    </div>
                </div>
                
                <?php if($_SESSION['user_type'] == 1) { ?>
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <select name="user_id" class="form-select">
                            <option value="">Select User Profile</option>
                            <?php while($s = mysqli_fetch_array($users_query)) { ?>
                                <option value="<?php echo $s['id']; ?>"
                                    <?php if(isset($_GET['user_id']) && $_GET['user_id'] == $s['id']) echo "selected"; ?>>
                                    <?php echo htmlspecialchars($s['first_name'] . ' ' . $s['last_name']); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <?php } ?>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100 h-100">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                </div>
            </div>
        </form>

        <script>
        function delete_row_fun(element, action, row_id) {
            var ok = confirm("Are you sure you want to delete this device?");
            if(!ok) return;

            var pass_data = { 'action': action, 'row_id': row_id };

            $.ajax({
                type: "POST",
                url: "pc_info_crud.php",
                data: pass_data,
                success: function(response) {
                    response = JSON.parse(response.trim());
                    if(response.status == "ok") {
                        $(element).closest('tr').fadeOut('slow');
                    } else {
                        alert(response.contentMsg);
                    }
                }
            });
        }
        </script>

        <?php
        // Filter variables
        $search = isset($_GET['search']) ? mysqli_real_escape_string($connect, $_GET['search']) : '';
        if ($_SESSION['user_type'] == 2) {
            $user_id = intval($_SESSION['user_id']);
        } else {
            $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
        }

        $sql = "
            SELECT 
                pc_info.id,
                pc_info.pc_name,
                pc_info.api_serial,
                pc_info.user_id,
                users.first_name,
                users.last_name
            FROM pc_info
            LEFT JOIN users ON users.id = pc_info.user_id
            WHERE 1
        ";

        if($search !== '') {
            $sql .= "
                AND (
                    pc_info.pc_name LIKE '%$search%'
                    OR pc_info.api_serial LIKE '%$search%'
                )
            ";
        }

        if($user_id > 0) {
            $sql .= " AND pc_info.user_id = $user_id ";
        }

        $sql .= " ORDER BY pc_info.id DESC";
        $query = mysqli_query($connect, $sql);
        ?>

        <!-- Table View -->
        <div class="table-responsive">
            <table class="table table-hover" dir="ltr">
                <thead>
                    <tr class="text-center">
                        <th width="6%">#</th>
                        <th width="24%">Owner Account</th>
                        <th width="24%">Device Host Name</th>
                        <th width="26%">API Serial Key</th>
                        <th width="24%">Operational Audit</th>
                        <th width="6%">Edit</th>
                        <th width="6%">Delete</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                $row_number = 0;
                while ($row = mysqli_fetch_array($query)) {
                    $row_number++;
                ?>
                    <tr class="text-center">
                        <td><?php echo $row_number; ?></td>

                        <!-- Account Owner -->
                        <td class="fw-bold" style="color: #0d6efd;">
                            <?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?>
                        </td>

                        <!-- PC HostName -->
                        <td><?php echo htmlspecialchars($row['pc_name']); ?></td>
                        
                        <!-- API Key -->
                        <td>
                            <code style="color: #38bdf8; font-size: 13px; font-family: 'Consolas', monospace;">
                                <?php echo htmlspecialchars($row['api_serial']); ?>
                            </code>
                        </td>
                        
                        <!-- Security Audit button -->
                        <td>
                            <a href="report.php?pc_info_id=<?php echo $row['id'] ;?>" class="btn btn-outline-primary py-2 px-3 btn-sm">
                                <i class="fas fa-shield-alt me-1"></i> Security Dashboard
                            </a>
                        </td>

                        <!-- Edit -->
                        <td>
                            <a title="Edit Settings" href="pc_info_form.php?action=edit_row&row_id=<?php echo $row['id']; ?>" class="btn btn-link p-0">
                                <i class="fas fa-edit text-primary fa-lg" style="font-size: 1.2rem;"></i>
                            </a>
                        </td>

                        <!-- Delete -->
                        <td>
                            <a onclick="delete_row_fun(this,'cancel_row',<?php echo $row['id']; ?>)" title="Remove Device" class="btn btn-link p-0" style="cursor:pointer;">
                                <i class="fas fa-trash-alt text-danger fa-lg" style="font-size: 1.2rem;"></i>
                            </a>
                        </td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>
        </div>

    </div>
</div>

<?php
include "footer.php";
?>
