<?php
include "config.php";

if ($_SESSION['user_type'] != 1) {
    if (file_exists('../index.php')) echo "<script>window.top.location.href = '../index.php';</script>";
    else if (file_exists('../../index.php')) echo "<script>window.top.location.href = '../../index.php';</script>";
    exit;
}

if (isset($_POST['_SAVE_UPDATE_BTN_'])) {

    $name = mysqli_real_escape_string($connect, $_POST['name']);

    // SAVE NEW CITY
    if ($_POST['_SAVE_UPDATE_BTN_'] == 'Save') {
        $sql = "INSERT INTO country (name) VALUES ('$name')";
        $query = mysqli_query($connect, $sql);

        if ($query) {
            header('Location: country.php');
            exit;
        } else {
            echo "Error while saving data.";
        }
    }

    // UPDATE EXISTING CITY
    else if ($_POST['_SAVE_UPDATE_BTN_'] == 'Update') {
        $country_id = intval($_POST['country_id']);
        $sql = "UPDATE country SET name='$name' WHERE id='$country_id'";
        $query = mysqli_query($connect, $sql);

        if ($query) {
            header('Location: country.php');
            exit;
        } else {
            echo "Error while updating data.";
        }
    }
}

// DELETE CITY (SOFT DELETE)
if (isset($_REQUEST['action']) && $_REQUEST['action'] == '_DELETE_DATA_') {
    if (isset($_SERVER['HTTP_REFERER'])) {
        $country_id = intval($_GET['country_id']);
        if ($country_id) {
            $sql = "UPDATE country SET archivedIt=1 WHERE id='$country_id'";
            $del = mysqli_query($connect, $sql);
            if ($del) {
                header('Location: country.php');
                exit;
            } else {
                echo "Error while deleting record.";
            }
        }
    } else {
        die("Invalid request");
    }
}
?>

