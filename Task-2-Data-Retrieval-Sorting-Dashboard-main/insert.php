<?php

$conn = mysqli_connect("localhost","root","","student_db");

$name = $_POST['name'];
$email = $_POST['email'];
$dob = $_POST['dob'];
$department = $_POST['department'];
$phone = $_POST['phone'];

$sql = "INSERT INTO students(name,email,dob,department,phone)
VALUES('$name','$email','$dob','$department','$phone')";

if(mysqli_query($conn,$sql)){
header("Location: index.html?success=1");
}
else{
echo "Database Error";
}

?>