<?php

include "db.php";

$fullname = $_POST['fullname'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$blood = $_POST['blood'];
$height = $_POST['height'];
$religion = $_POST['religion'];

$status = $_POST['status'];

$qualification = $_POST['qualification'];
$occupation = $_POST['occupation'];
$income = $_POST['income'];
$work = $_POST['work'];

$father = $_POST['father'];
$mother = $_POST['mother'];

$mobile = $_POST['mobile'];
$email = $_POST['email'];
$address = $_POST['address'];

$sql = "INSERT INTO biodata
(fullname,dob,gender,blood_group,height,religion,marital_status,
qualification,occupation,income,work_location,
father_name,mother_name,
mobile,email,address)

VALUES

('$fullname','$dob','$gender','$blood','$height','$religion','$status',
'$qualification','$occupation','$income','$work',
'$father','$mother',
'$mobile','$email','$address')";

if($conn->query($sql)){

header("Location:index.php?success=1");

}else{

header("Location:index.php?error=1");

}

?>