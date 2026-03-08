<?php
include "db.php";

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM biodata WHERE id=$id");

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Biodata</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="wrapper">

<h1>Update Biodata</h1>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<label>Name</label>
<input type="text" name="fullname" value="<?php echo $row['fullname']; ?>">

<label>DOB</label>
<input type="date" name="dob" value="<?php echo $row['dob']; ?>">

<label>Gender</label>
<input type="text" name="gender" value="<?php echo $row['gender']; ?>">

<label>Blood Group</label>
<input type="text" name="blood" value="<?php echo $row['blood_group']; ?>">

<label>Height</label>
<input type="text" name="height" value="<?php echo $row['height']; ?>">

<label>Religion</label>
<input type="text" name="religion" value="<?php echo $row['religion']; ?>">

<label>Status</label>
<input type="text" name="status" value="<?php echo $row['marital_status']; ?>">

<label>Qualification</label>
<input type="text" name="qualification" value="<?php echo $row['qualification']; ?>">

<label>Occupation</label>
<input type="text" name="occupation" value="<?php echo $row['occupation']; ?>">

<label>Income</label>
<input type="text" name="income" value="<?php echo $row['income']; ?>">

<label>Work Location</label>
<input type="text" name="work" value="<?php echo $row['work_location']; ?>">

<label>Father</label>
<input type="text" name="father" value="<?php echo $row['father_name']; ?>">

<label>Mother</label>
<input type="text" name="mother" value="<?php echo $row['mother_name']; ?>">

<label>Mobile</label>
<input type="text" name="mobile" value="<?php echo $row['mobile']; ?>">

<label>Email</label>
<input type="text" name="email" value="<?php echo $row['email']; ?>">

<label>Address</label>
<textarea name="address"><?php echo $row['address']; ?></textarea>

<button type="submit">Update</button>

</form>

</div>

</body>
</html>