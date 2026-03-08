<!DOCTYPE html>
<html>
<head>

<title>Matrimonial Biodata</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="wrapper">

<h1>Matrimonial Biodata</h1>

<a href="view.php" class="addbtn">View All Biodata</a>

<form action="save.php" method="POST">

<section>

<h2>Personal Information</h2>

<div class="grid">

<div>
<label>Full Name</label>
<input type="text" name="fullname" required>
</div>

<div>
<label>Date of Birth</label>
<input type="date" name="dob" required>
</div>

<div>
<label>Gender</label>

<label><input type="radio" name="gender" value="Male"> Male</label>
<label><input type="radio" name="gender" value="Female"> Female</label>

</div>

<div>
<label>Blood Group</label>

<select name="blood">

<option value="A+">A+</option>
<option value="B+">B+</option>
<option value="O+">O+</option>

</select>

</div>

<div>
<label>Height</label>
<input type="text" name="height">
</div>

<div>
<label>Religion</label>
<input type="text" name="religion">
</div>

</div>

</section>

<section>

<h2>Marital Status</h2>

<label><input type="radio" name="status" value="Single"> Single</label>
<label><input type="radio" name="status" value="Married"> Married</label>

</section>

<section>

<h2>Education & Career</h2>

<div class="grid">

<div>
<label>Qualification</label>
<input type="text" name="qualification">
</div>

<div>
<label>Occupation</label>
<input type="text" name="occupation">
</div>

<div>
<label>Income</label>
<input type="text" name="income">
</div>

<div>
<label>Work Location</label>
<input type="text" name="work">
</div>

</div>

</section>

<section>

<h2>Family Details</h2>

<div class="grid">

<div>
<label>Father Name</label>
<input type="text" name="father">
</div>

<div>
<label>Mother Name</label>
<input type="text" name="mother">
</div>

</div>

</section>

<section>

<h2>Contact Information</h2>

<div class="grid">

<div>
<label>Mobile</label>
<input type="text" name="mobile" placeholder="01XXXXXXXXX">
</div>

<div>
<label>Email</label>
<input type="email" name="email">
</div>

<div class="full">
<label>Address</label>
<textarea name="address"></textarea>
</div>

</div>

</section>

<button type="submit">Submit Biodata</button>

</form>

</div>


<!-- SUCCESS POPUP -->

<?php if(isset($_GET['success'])){ ?>

<div id="toast-success">
✅ Biodata Saved Successfully
</div>

<?php } ?>


<!-- ERROR POPUP -->

<?php if(isset($_GET['error'])){ ?>

<div id="toast-error">
❌ Something went wrong
</div>

<?php } ?>


<script>

setTimeout(function(){

let success=document.getElementById("toast-success");
let error=document.getElementById("toast-error");

if(success){
success.style.display="none";
}

if(error){
error.style.display="none";
}

},3000);

</script>


</body>
</html>