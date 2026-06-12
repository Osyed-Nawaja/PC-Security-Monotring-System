<?php

include "config.php";

$jsonBack = array();



if ($_SESSION['user_type'] != 1)
{
    $jsonBack["status"] = "error";

    $jsonBack["contentMsg"] =
    "You do not have permissions";

    echo json_encode($jsonBack);

    exit();
}



$jsonBack = array();



// ===========================
// Delete Record
// ===========================

if ($_REQUEST['action'] == 'cancel_row')
{

    $row_id = intval($_REQUEST['row_id']);


    $delete = mysqli_query(

        $connect,

        "
        DELETE FROM cmd_Training
        WHERE id='$row_id'
        "

    );


    if (!$delete)
    {
        $jsonBack["status"] = "error";

        $jsonBack["contentMsg"] =
        "An error occurred while deleting the record";

        echo json_encode($jsonBack);

        exit();
    }


    $jsonBack["status"] = "ok";

    $jsonBack["contentMsg"] =
    "Record deleted successfully";

    echo json_encode($jsonBack);

    exit();
}



// ===========================
// Add OR Edit
// ===========================

if
(
    $_POST['action'] == 'add_row'
    ||
    $_POST['action'] == 'edit_row'
)
{

    // ===========================
    // Question
    // ===========================

    $question = mysqli_real_escape_string(

        $connect,

        $_POST['question']

    );


    if (empty($question))
    {

        $jsonBack["status"] = "error";

        $jsonBack["contentMsg"] =
        "Question is required";

        echo json_encode($jsonBack);

        exit();
    }


    $question = "'$question'";



    // ===========================
    // Answer
    // ===========================

    $answer = mysqli_real_escape_string(

        $connect,

        $_POST['answer']

    );


    if (empty($answer))
    {
        $answer = "NULL";
    }
    else
    {
        $answer = "'$answer'";
    }



    // ===========================
    // Answer Status
    // 1 = Normal
    // 2 = Warning
    // 3 = Risk
    // ===========================

    $answer_status = mysqli_real_escape_string(

        $connect,

        $_POST['answer_status']

    );


    if
    (
        empty($answer_status)
        ||
        !in_array($answer_status, array('1','2','3'))
    )
    {
        $answer_status = "'1'";
    }
    else
    {
        $answer_status = "'$answer_status'";
    }


    // ===========================
    // Command Name Scope
    // ===========================

    $command_name = mysqli_real_escape_string(

        $connect,

        $_POST['command_name']

    );

    if (empty($command_name))
    {
        $command_name = "NULL";
    }
    else
    {
        $command_name = "'$command_name'";
    }

}



// ===========================
// Add Record
// ===========================

if ($_POST['action'] == 'add_row')
{

    $sql = "

        INSERT INTO cmd_Training
        (

            question,
            answer,
            answer_status,
            command_name

        )

        VALUES
        (

            $question,
            $answer,
            $answer_status,
            $command_name

        )

    ";



    $insert1 = mysqli_query($connect, $sql);


    if (!$insert1)
    {

        $jsonBack["status"] = "error";

        $jsonBack["contentMsg"] =
        "An error occurred while adding the record";

        echo json_encode($jsonBack);

        exit();
    }



    $ok_msg = "Record saved successfully";

}



// ===========================
// Edit Record
// ===========================

if ($_POST['action'] == 'edit_row')
{

    $row_id = intval($_POST['row_id']);


    $sql = "

        UPDATE cmd_Training SET

            question      = $question,
            answer        = $answer,
            answer_status = $answer_status,
            command_name  = $command_name

        WHERE id = $row_id

    ";



    $update = mysqli_query($connect, $sql);


    if (!$update)
    {

        $jsonBack["status"] = "error";

        $jsonBack["contentMsg"] =
        "An error occurred while saving the changes";

        echo json_encode($jsonBack);

        exit();
    }



    $ok_msg = "Record updated successfully";

}



// ===========================
// Success Response
// ===========================

$jsonBack["status"] = "ok";

$jsonBack["contentMsg"] = $ok_msg;

echo json_encode($jsonBack);

exit();

?>
