<?php

require "config.php";

$jsonBack = array();

$phone=mysqli_real_escape_string($connect, $data['phone']);

$sql="SELECT * FROM `users` WHERE 1 AND phone='$phone'";
$query = mysqli_query($GLOBALS['connect'], $sql);
if($row= mysqli_fetch_array($query))
{
  $sql="INSERT INTO `forget_password`(`user_id`) VALUES ('$row[id]')";
  $insert1 = mysqli_query($GLOBALS['connect'], $sql);
  file_put_contents("debug/forget_password.debug", $sql);
  //----------------------
  $response=array("status"=>"ok","contentMsg"=>"سيتم التواصل معك لاستعادة كلمة المرور");
  $jsonBack=json_encode($response);
  //----------------------
  print($jsonBack);
  exit;
}
else
{
  //----------------------
  $response=array("status"=>"error","contentMsg"=>"اسم المستخدم غير موجود للمشتركين ");
  $jsonBack=json_encode($response);
  //----------------------
  
  print($jsonBack);
  exit;
}

echo json_encode($jsonBack);

?>

