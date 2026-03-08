<?php

include "db.php";

$id = $_POST['id'];

$conn->query("UPDATE biodata SET

fullname='$_POST[fullname]',
dob='$_POST[dob]',
gender='$_POST[gender]',
blood_group='$_POST[blood]',
height='$_POST[height]',
religion='$_POST[religion]',
marital_status='$_POST[status]',
qualification='$_POST[qualification]',
occupation='$_POST[occupation]',
income='$_POST[income]',
work_location='$_POST[work]',
father_name='$_POST[father]',
mother_name='$_POST[mother]',
mobile='$_POST[mobile]',
email='$_POST[email]',
address='$_POST[address]'

WHERE id=$id");

header("Location:view.php");

?>