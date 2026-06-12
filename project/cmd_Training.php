<?php
include "header.php";

if($_SESSION['user_type'] != 1 )
{
    if(file_exists('index.php')) {
        echo "<script>window.top.location.href = 'index.php';</script>";
    } else if(file_exists('../index.php')) {
        echo "<script>window.top.location.href = '../index.php';</script>";
    }
    exit;
}
?>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<div class="container-fluid py-5"></div>
<div class="container-fluid py-5">
    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary mb-0">Training Management</h2>
            <button class="btn btn-secondary text-white" onclick="openModal('add_row', null)">
                <i class="fas fa-plus"></i> Add Learning
            </button>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <table id="trainingTable" class="table table-bordered table-hover w-100" dir="ltr">
                    <thead>
                        <tr class="text-center">
                            <th width="5%">#</th>
                            <th width="20%">Detection Rule</th>
                            <th>Diagnostic Response</th>
                            <th width="15%">Command Scope</th>
                            <th width="10%">Status</th>
                            <th width="8%">Edit</th>
                            <th width="8%">Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM cmd_Training ORDER BY id DESC";
                        $query = mysqli_query($connect, $sql);
                        $row_number = 0;

                        while ($row = mysqli_fetch_array($query)) {
                            $row_number++;
                            $id = $row['id'];
                            $q = htmlspecialchars($row['question']);
                            $a = htmlspecialchars($row['answer']);
                            $c = htmlspecialchars($row['command_name']);
                            $s = $row['answer_status'];
                        ?>
                        <tr>
                            <td class="text-center"><?php echo $row_number; ?></td>
                            <td><?php echo $q; ?></td>
                            <td style="white-space: pre-line;"><?php echo nl2br($a); ?></td>
                            <td class="text-center">
                                <?php 
                                if (empty($c) || $c == 'General') {
                                    echo "<div class='bg-secondary text-white rounded p-1 small text-wrap text-center mx-auto' style='max-width: 300px;'>General</div>";
                                } else {
                                    echo "<div class='bg-primary text-white rounded p-1 small text-wrap text-start mx-auto' style='max-width: 300px; word-break: break-word; line-height: 1.4;'>$c</div>";
                                }
                                ?>
                            </td>
                            <td class="text-center">
                                <?php 
                                if($s == '1') echo "<span class='badge bg-success'>Normal</span>";
                                else if($s == '2') echo "<span class='badge bg-warning text-dark'>Warning</span>";
                                else if($s == '3') echo "<span class='badge bg-danger'>Risk</span>";
                                else echo "-";
                                ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary" onclick="openModal('edit_row', this)"
                                        data-id="<?php echo $id; ?>" 
                                        data-question="<?php echo htmlspecialchars($row['question'], ENT_QUOTES); ?>" 
                                        data-answer="<?php echo htmlspecialchars($row['answer'], ENT_QUOTES); ?>" 
                                        data-command="<?php echo htmlspecialchars($row['command_name'], ENT_QUOTES); ?>" 
                                        data-status="<?php echo $s; ?>">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-danger" onclick="delete_row_fun(this, <?php echo $id; ?>)">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="trainingModal" tabindex="-1" aria-labelledby="trainingModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-light rounded-top-4">
        <h5 class="modal-title text-dark fw-bold" id="trainingModalLabel">Add Training</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4">
        
        <input type="hidden" id="modal_action" value="add_row">
        <input type="hidden" id="modal_row_id" value="">

        <!-- Question -->
        <div class="mb-3">
            <label class="form-label fw-bold">Detection Rule (Text or /Regex/)</label>
            <textarea id="modal_question" class="form-control" rows="2"></textarea>
            <div class="form-text text-muted" style="font-size: 0.85rem;">
                <i class="fas fa-info-circle"></i> Supports exact phrases, multi-word <code>word1+word2</code>, or powerful Regex patterns like <code>/(error|fail).*disk/i</code>
            </div>
        </div>

        <div class="row">
            <!-- Command Scope -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Command Scope</label>
                <select id="modal_command_name" class="form-select">
                    <option value="General">General / Any Command</option>
                    <?php
                    $cmdsQuery = mysqli_query($connect, "SELECT fullcommand FROM commands ORDER BY fullcommand ASC");
                    while($cmdRow = mysqli_fetch_assoc($cmdsQuery)) {
                        $cVal = htmlspecialchars($cmdRow['fullcommand']);
                        echo "<option value='$cVal'>$cVal</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Answer Status -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Answer Status</label>
                <select id="modal_answer_status" class="form-select">
                    <option value="1">Normal</option>
                    <option value="2">Warning</option>
                    <option value="3">Risk</option>
                </select>
            </div>
        </div>

        <!-- Answer -->
        <div class="mb-3">
            <label class="form-label fw-bold">Diagnostic Response / Advice</label>
            <textarea id="modal_answer" class="form-control" rows="5"></textarea>
        </div>

      </div>
      <div class="modal-footer bg-light rounded-bottom-4 border-0">
        <div id="modal_response_msg" class="me-auto fw-bold"></div>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary px-4" onclick="saveTraining()">Save</button>
      </div>
    </div>
  </div>
</div>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    $('#trainingTable').DataTable({
        pageLength: 10,
        responsive: true,
        order: [[0, "asc"]],
        language: {
            search: "Search rules & responses:"
        }
    });
});

var trainingModal;
$(document).ready(function() {
    trainingModal = new bootstrap.Modal(document.getElementById('trainingModal'));
});

function openModal(action, btn) {
    $("#modal_response_msg").removeClass().text("");
    $("#modal_action").val(action);

    if (action === 'add_row') {
        $("#trainingModalLabel").text("Add Training");
        $("#modal_row_id").val("");
        $("#modal_question").val("");
        $("#modal_answer").val("");
        $("#modal_command_name").val("General");
        $("#modal_answer_status").val("1");
    } else {
        $("#trainingModalLabel").text("Edit Training");
        var $btn = $(btn);
        $("#modal_row_id").val($btn.attr("data-id"));
        $("#modal_question").val($btn.attr("data-question"));
        $("#modal_answer").val($btn.attr("data-answer"));
        
        var cmd = $btn.attr("data-command");
        if(cmd == "" || cmd == "General") {
            $("#modal_command_name").val("General");
        } else {
            $("#modal_command_name").val(cmd);
        }

        $("#modal_answer_status").val($btn.attr("data-status"));
    }
    
    trainingModal.show();
}

function saveTraining() {
    var action = $("#modal_action").val();
    var row_id = $("#modal_row_id").val();
    var question = $("#modal_question").val();
    var answer = $("#modal_answer").val();
    var answer_status = $("#modal_answer_status").val();
    var command_name = $("#modal_command_name").val();

    if(question.trim() == '') {
        alert('Detection Rule is required');
        return;
    }

    var pass_data = new FormData();
    pass_data.append('action', action);
    pass_data.append('question', question);
    pass_data.append('answer', answer);
    pass_data.append('answer_status', answer_status);
    pass_data.append('command_name', command_name);

    if(action == 'edit_row') {
        pass_data.append('row_id', row_id);
    }

    $.ajax({
        type: "POST",
        url: "cmd_Training_crud.php",
        data: pass_data,
        contentType: false,
        processData: false,
        success: function(response) {
            response = JSON.parse(response.trim());
            if(response.status == "ok") {
                $("#modal_response_msg").removeClass().addClass("text-success").text(response.contentMsg);
                setTimeout(function() {
                    location.reload();
                }, 600);
            } else {
                $("#modal_response_msg").removeClass().addClass("text-danger").text(response.contentMsg);
            }
        }
    });
}

function delete_row_fun(element, row_id) {
    if(!confirm("Are you sure you want to delete this record?")) return;

    var pass_data = {
        'action' : 'cancel_row',
        'row_id' : row_id
    };

    $.ajax({
        type: "POST",
        url: "cmd_Training_crud.php",
        data: pass_data,
        success: function(response) {
            response = JSON.parse(response.trim());
            if(response.status == "ok") {
                location.reload();
            } else {
                alert(response.contentMsg);
            }
        }
    });
}
</script>

<?php
include "footer.php";
?>
