<?php
include "config.php"; 

$jsonBack = array();

// Check user permissions
if ($_SESSION['user_type'] != 1) {
    $jsonBack["status"] = "error";
    $jsonBack["contentMsg"] = "You do not have permission";
    echo json_encode($jsonBack);
    exit();
}

// Function to upload an image
function image_upload($datafile) {
    $element_name = $datafile['element_name'];
    $upload_folder_location = $datafile['upload_folder_location'];

    $targetFile = $upload_folder_location . basename($_FILES[$element_name]["name"]);
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Generate a unique file name
    $new_name = rand() . "_image_upload_" . time() . "." . $imageFileType;
    $targetFile = $upload_folder_location . $new_name;

    if (move_uploaded_file($_FILES[$element_name]["tmp_name"], $targetFile)) {
        return $new_name;
    } else {
        return -1;
    }
}

$jsonBack = array();
$user_id = $_SESSION['user_id'];

// Delete record
if ($_REQUEST['action'] == 'cancel_row') {
    $row_id = intval($_REQUEST['row_id']);

    $delete = mysqli_query($connect, "DELETE FROM `main_slider` WHERE id='$row_id'");

    if (!$delete) {
        $jsonBack["status"] = "error";
        $jsonBack["contentMsg"] = "Error deleting the record";
        echo json_encode($jsonBack);
        exit();
    }

    $jsonBack["status"] = "ok";
    $jsonBack["contentMsg"] = "Record deleted successfully";
    echo json_encode($jsonBack);
    exit();
}

// Add new record
if ($_POST['action'] == 'add_row') {

    if (empty($_FILES['img']['name'])) {
        $jsonBack["status"] = "error";
        $jsonBack["contentMsg"] = "Image is required";
        echo json_encode($jsonBack);
        exit();
    }

    $datafile = array(
        'element_name' => 'img',
        'upload_folder_location' => "uploads/"
    );

    $img_dst = image_upload($datafile);

    if ($img_dst == -1) {
        $jsonBack["status"] = "error";
        $jsonBack["contentMsg"] = "Error uploading image";
        echo json_encode($jsonBack);
        exit();
    }

    $img_dst = mysqli_real_escape_string($connect, $img_dst);

    $sql = "
        INSERT INTO main_slider (img)
        VALUES ('$img_dst')
    ";

    $insert1 = mysqli_query($connect, $sql);

    if (!$insert1) {
        $jsonBack["status"] = "error";
        $jsonBack["contentMsg"] = "Error adding the record";
        echo json_encode($jsonBack);
        exit();
    }

    $jsonBack["status"] = "ok";
    $jsonBack["contentMsg"] = "Record added successfully";
    echo json_encode($jsonBack);
    exit();
}

// Edit record
if ($_POST['action'] == 'edit_row') {

    $row_id = intval($_POST['row_id']);

    if (empty($_FILES['img']['name'])) {
        $jsonBack["status"] = "error";
        $jsonBack["contentMsg"] = "Please choose an image to update";
        echo json_encode($jsonBack);
        exit();
    }

    $datafile = array(
        'element_name' => 'img',
        'upload_folder_location' => "uploads/"
    );

    $img_dst = image_upload($datafile);

    if ($img_dst == -1) {
        $jsonBack["status"] = "error";
        $jsonBack["contentMsg"] = "Error uploading image";
        echo json_encode($jsonBack);
        exit();
    }

    $img_dst = mysqli_real_escape_string($connect, $img_dst);

    $sql = "
        UPDATE main_slider SET
            img='$img_dst'
        WHERE id=$row_id
    ";

    $update = mysqli_query($connect, $sql);

    if (!$update) {
        $jsonBack["status"] = "error";
        $jsonBack["contentMsg"] = "Error saving changes";
        echo json_encode($jsonBack);
        exit();
    }

    $jsonBack["status"] = "ok";
    $jsonBack["contentMsg"] = "Record updated successfully";
    echo json_encode($jsonBack);
    exit();
}

$jsonBack["status"] = "error";
$jsonBack["contentMsg"] = "Invalid action";
echo json_encode($jsonBack);
exit();
?>