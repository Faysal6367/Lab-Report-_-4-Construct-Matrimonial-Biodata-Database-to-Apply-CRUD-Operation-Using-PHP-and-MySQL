<?php
include "db.php";
$result = $conn->query("SELECT * FROM biodata");
?>

<!DOCTYPE html>
<html>
<head>
<title>All Biodata</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="wrapper">

<h1>All Biodata</h1>

<a href="index.php" class="addbtn">Add New Biodata</a>

<?php
while($row = $result->fetch_assoc()){
?>

<div class="biodata-card">

<div class="bio-grid">

<div>
<strong>Name:</strong>
<?php echo $row['fullname']; ?>
</div>

<div>
<strong>DOB:</strong>
<?php echo $row['dob']; ?>
</div>

<div>
<strong>Gender:</strong>
<?php echo $row['gender']; ?>
</div>

<div>
<strong>Blood:</strong>
<?php echo $row['blood_group']; ?>
</div>

<div>
<strong>Height:</strong>
<?php echo $row['height']; ?>
</div>

<div>
<strong>Religion:</strong>
<?php echo $row['religion']; ?>
</div>

<div>
<strong>Status:</strong>
<?php echo $row['marital_status']; ?>
</div>

<div>
<strong>Qualification:</strong>
<?php echo $row['qualification']; ?>
</div>

<div>
<strong>Occupation:</strong>
<?php echo $row['occupation']; ?>
</div>

<div>
<strong>Income:</strong>
<?php echo $row['income']; ?>
</div>

<div>
<strong>Work Location:</strong>
<?php echo $row['work_location']; ?>
</div>

<div>
<strong>Father:</strong>
<?php echo $row['father_name']; ?>
</div>

<div>
<strong>Mother:</strong>
<?php echo $row['mother_name']; ?>
</div>

<div>
<strong>Mobile:</strong>
<?php echo $row['mobile']; ?>
</div>

<div>
<strong>Email:</strong>
<?php echo $row['email']; ?>
</div>

<div class="full">
<strong>Address:</strong>
<?php echo $row['address']; ?>
</div>

</div>

<div class="action-btn">

<a href="edit.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a>

<a href="delete.php?id=<?php echo $row['id']; ?>" class="delete">Delete</a>

</div>

</div>

<?php
}
?>

</div>

</body>
</html>