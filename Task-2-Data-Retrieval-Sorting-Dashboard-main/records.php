<?php

$conn = mysqli_connect("localhost","root","","student_db");

$department="";
$sort="";

if(isset($_GET['department'])){
$department=$_GET['department'];
}

if(isset($_GET['sort'])){
$sort=$_GET['sort'];
}

$sql="SELECT * FROM students";

if($department!=""){
$sql.=" WHERE department='$department'";
}

if($sort=="name"){
$sql.=" ORDER BY name ASC";
}

if($sort=="dob"){
$sql.=" ORDER BY dob ASC";
}

$result=mysqli_query($conn,$sql);

$countQuery="SELECT department,COUNT(*) as total FROM students GROUP BY department";
$countResult=mysqli_query($conn,$countQuery);

?>

<!DOCTYPE html>
<html>
<head>
<title>Advanced Records</title>

<style>

*{
box-sizing:border-box;
font-family:Segoe UI;
}

body{
background:#0f0f0f;
color:white;
padding:40px;
animation:fadeIn 1s ease;
}

/* title */

h1{
text-align:center;
color:#00f7ff;
margin-bottom:25px;
}

/* control panel */

.controls{
text-align:center;
margin-bottom:20px;
}

select,button{
padding:10px;
border:none;
border-radius:6px;
margin:5px;
}

/* neon button */

button{
background:#ff0080;
color:white;
cursor:pointer;
}

button:hover{
background:#ff2da0;
box-shadow:0 0 10px #ff0080;
}

/* table */

table{
width:85%;
margin:auto;
border-collapse:collapse;
background:#181818;
box-shadow:0 0 15px rgba(0,255,255,0.2);
}

th{
background:#00f7ff;
color:black;
padding:12px;
}

td{
padding:10px;
text-align:center;
}

tr:nth-child(even){
background:#242424;
}

tr:hover{
background:#333;
}

/* stats */

.stats{
width:350px;
margin:40px auto;
background:#181818;
padding:20px;
border-radius:10px;
box-shadow:0 0 15px rgba(0,255,255,0.3);
}

.stats h3{
text-align:center;
color:#00f7ff;
margin-bottom:10px;
}

/* back button */

.back{
display:block;
width:200px;
margin:30px auto;
text-align:center;
padding:10px;
background:#00f7ff;
color:black;
text-decoration:none;
border-radius:6px;
}

.back:hover{
background:#00d0d6;
}

/* animation */

@keyframes fadeIn{
from{
opacity:0;
transform:translateY(20px);
}
to{
opacity:1;
transform:translateY(0);
}
}

</style>

</head>

<body>

<h1>Advanced Student Records</h1>

<div class="controls">

<form method="GET">

<select name="department">

<option value="">All Departments</option>
<option>CSE</option>
<option>ECE</option>
<option>IT</option>
<option>MECH</option>

</select>

<select name="sort">

<option value="">Sort</option>
<option value="name">Sort by Name</option>
<option value="dob">Sort by DOB</option>

</select>

<button type="submit">Apply</button>

</form>

</div>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>DOB</th>
<th>Department</th>
<th>Phone</th>
</tr>

<?php

while($row=mysqli_fetch_assoc($result)){

echo "<tr>
<td>".$row['id']."</td>
<td>".$row['name']."</td>
<td>".$row['email']."</td>
<td>".$row['dob']."</td>
<td>".$row['department']."</td>
<td>".$row['phone']."</td>
</tr>";

}

?>

</table>

<div class="stats">

<h3>Students per Department</h3>

<?php

while($row=mysqli_fetch_assoc($countResult)){
echo "<p>".$row['department']." : ".$row['total']."</p>";
}

?>

</div>

<a class="back" href="index.html">Back to Registration</a>

</body>
</html>