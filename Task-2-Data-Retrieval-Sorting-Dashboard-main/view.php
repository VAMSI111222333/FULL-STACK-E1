<?php
$conn = mysqli_connect("localhost","root","","student_db");
$sql = "SELECT * FROM students";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Records</title>

<style>

body{
background:#0f0f0f;
font-family:Segoe UI;
color:white;
padding:40px;
}

h1{
text-align:center;
color:#00f7ff;
margin-bottom:30px;
}

table{
width:80%;
margin:auto;
border-collapse:collapse;
background:#181818;
box-shadow:0 0 15px rgba(0,255,255,0.2);
}

th{
background:#ff0080;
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
font-weight:bold;
}

.back:hover{
background:#00d0d6;
}

</style>
</head>

<body>

<h1>Registered Students</h1>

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
while($row = mysqli_fetch_assoc($result)){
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

<a class="back" href="index.html">Back to Registration</a>

</body>
</html>