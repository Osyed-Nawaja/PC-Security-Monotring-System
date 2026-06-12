<?php
include "config.php"; 

$jsonBack = array();

if ($_SESSION['user_type'] != 1 && $_SESSION['user_type'] != 2) {
    $jsonBack["status"] = "error";
    $jsonBack["contentMsg"] = "You do not have permissions";
    echo json_encode($jsonBack);
    exit();
}

$jsonBack = array();



// Delete a record
if ($_REQUEST['action'] == 'cancel_row') {
    $row_id = intval($_REQUEST['row_id']);

    $delete = mysqli_query($connect, "DELETE FROM `pc_info` WHERE id='$row_id'");
    if (!$delete) {
        $jsonBack["status"] = "error";
        $jsonBack["contentMsg"] = "An error occurred while deleting the record";
        echo json_encode($jsonBack);
        exit();
    }

    $ok_msg = "Record deleted successfully";
    $jsonBack["status"] = "ok";
    $jsonBack["contentMsg"] = $ok_msg;
    echo json_encode($jsonBack);
    exit();
}

// Add or edit a record
if ($_POST['action'] == 'add_row' || $_POST['action'] == 'edit_row') {
    $user_id = intval($_SESSION['user_id']);
    $pc_name = mysqli_real_escape_string($connect, $_POST['pc_name']);
    if (empty($pc_name)) {
        $jsonBack["status"] = "error";
        $jsonBack["contentMsg"] = "Title is required";
        echo json_encode($jsonBack);
        exit();
    }
    $pc_name = "'$pc_name'";

    $api_serial = mysqli_real_escape_string($connect, $_POST['api_serial']);
    if (empty($api_serial)) {
        $api_serial = "NULL";
    } else {
        $api_serial = "'$api_serial'";
    }
}

// Add a new record
if ($_POST['action'] == 'add_row') {
    $sql = "
        INSERT INTO pc_info (pc_name, api_serial,user_id)
        VALUES ($pc_name, $api_serial,$user_id)
    ";


    $insert1 = mysqli_query($connect, $sql);

    if (!$insert1) {
        $jsonBack["status"] = "error";
        $jsonBack["contentMsg"] = "An error occurred while adding the record";
        echo json_encode($jsonBack);
        exit();
    }

    $ok_msg = "Record saved successfully";
}

// Edit an existing record
if ($_POST['action'] == 'edit_row') {
    $row_id = intval($_POST['row_id']);

    $sql = "
        UPDATE pc_info SET 
            pc_name = $pc_name,
            api_serial = $api_serial,
            user_id = $user_id
        WHERE id = $row_id
    ";

    $update = mysqli_query($connect, $sql);

    if (!$update) {
        $jsonBack["status"] = "error";
        $jsonBack["contentMsg"] = "An error occurred while saving the changes";
        echo json_encode($jsonBack);
        exit();
    }

    $ok_msg = "Record updated successfully";
}

$jsonBack["status"] = "ok";
$jsonBack["contentMsg"] = $ok_msg;
echo json_encode($jsonBack);
exit();
?>

