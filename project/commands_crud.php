<?php
include "config.php";

session_start();

$jsonBack = array();

/* =========================
   Permission Check
========================= */
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 1) {
    $jsonBack["status"] = "error";
    $jsonBack["contentMsg"] = "You do not have permission.";
    echo json_encode($jsonBack);
    exit();
}

/* =========================
   Cancel (Soft Delete)
========================= */
if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'cancel_row') {

    $row_id = intval($_REQUEST['row_id']);

    $delete = mysqli_query($connect, "
        UPDATE commands 
        SET archivedIt=1 
        WHERE id=$row_id
    ");

    if (!$delete) {
        $jsonBack["status"] = "error";
        $jsonBack["contentMsg"] = "Error deleting record.";
        echo json_encode($jsonBack);
        exit();
    }

    $jsonBack["status"] = "ok";
    $jsonBack["contentMsg"] = "Command deleted successfully.";
    echo json_encode($jsonBack);
    exit();
}

/* =========================
   Add or Edit
========================= */
if (isset($_POST['action']) && 
   ($_POST['action'] == 'add_row' || $_POST['action'] == 'edit_row')) {

    if (!isset($_POST['fullcommand']) || trim($_POST['fullcommand']) == "") {
        $jsonBack["status"] = "error";
        $jsonBack["contentMsg"] = "Command text is required.";
        echo json_encode($jsonBack);
        exit();
    }

    $fullcommand = mysqli_real_escape_string($connect, trim($_POST['fullcommand']));

    /* =========================
       Add Command
    ========================= */
    if ($_POST['action'] == 'add_row') {

        $sql = "
            INSERT INTO commands (fullcommand, archivedIt)
            VALUES ('$fullcommand', 0)
        ";

        $insert = mysqli_query($connect, $sql);

        if (!$insert) {
            $jsonBack["status"] = "error";
            $jsonBack["contentMsg"] = "Error adding command.";
            echo json_encode($jsonBack);
            exit();
        }

        $jsonBack["status"] = "ok";
        $jsonBack["contentMsg"] = "Command added successfully.";
        echo json_encode($jsonBack);
        exit();
    }

    /* =========================
       Edit Command
    ========================= */
    if ($_POST['action'] == 'edit_row') {

        if (!isset($_POST['row_id'])) {
            $jsonBack["status"] = "error";
            $jsonBack["contentMsg"] = "Missing record ID.";
            echo json_encode($jsonBack);
            exit();
        }

        $row_id = intval($_POST['row_id']);

        $sql = "
            UPDATE commands 
            SET fullcommand='$fullcommand'
            WHERE id=$row_id
        ";

        $update = mysqli_query($connect, $sql);

        if (!$update) {
            $jsonBack["status"] = "error";
            $jsonBack["contentMsg"] = "Error updating command.";
            echo json_encode($jsonBack);
            exit();
        }

        $jsonBack["status"] = "ok";
        $jsonBack["contentMsg"] = "Command updated successfully.";
        echo json_encode($jsonBack);
        exit();
    }
}

/* =========================
   Invalid Request
========================= */
$jsonBack["status"] = "error";
$jsonBack["contentMsg"] = "Invalid request.";
echo json_encode($jsonBack);
exit();
?>
