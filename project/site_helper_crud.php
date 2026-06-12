<?php
session_start();
include "config.php";

// Ensure only admin can perform crud
if ($_SESSION['user_type'] != 1) {
    echo json_encode(['status' => 'error', 'contentMsg' => 'Unauthorized access.']);
    exit;
}

$action = $_POST['action'] ?? '';

if ($action == 'add_row') {
    $topic = mysqli_real_escape_string($connect, $_POST['topic']);
    $description = mysqli_real_escape_string($connect, $_POST['description']);

    $sql = "INSERT INTO site_helper (topic, description) VALUES ('$topic', '$description')";
    if (mysqli_query($connect, $sql)) {
        echo json_encode(['status' => 'ok']);
    } else {
        echo json_encode(['status' => 'error', 'contentMsg' => 'Database error: ' . mysqli_error($connect)]);
    }
} 
else if ($action == 'edit_row') {
    $row_id = $_POST['row_id'];
    $topic = mysqli_real_escape_string($connect, $_POST['topic']);
    $description = mysqli_real_escape_string($connect, $_POST['description']);

    $sql = "UPDATE site_helper SET topic='$topic', description='$description' WHERE id='$row_id'";
    if (mysqli_query($connect, $sql)) {
        echo json_encode(['status' => 'ok']);
    } else {
        echo json_encode(['status' => 'error', 'contentMsg' => 'Database error: ' . mysqli_error($connect)]);
    }
} 
else if ($action == 'cancel_row') {
    $row_id = $_POST['row_id'];
    $sql = "DELETE FROM site_helper WHERE id='$row_id'";
    if (mysqli_query($connect, $sql)) {
        echo json_encode(['status' => 'ok']);
    } else {
        echo json_encode(['status' => 'error', 'contentMsg' => 'Database error: ' . mysqli_error($connect)]);
    }
}
?>
