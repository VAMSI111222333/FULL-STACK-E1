<?php

$conn = mysqli_connect("localhost","root","","payment_system");

$message="";

if(isset($_POST['pay']))
{

$user_id = 1;
$merchant_id = 2;
$amount = $_POST['amount'];

mysqli_begin_transaction($conn);

try{

$check = mysqli_query($conn,"SELECT balance FROM accounts WHERE account_id=$user_id");
$row = mysqli_fetch_assoc($check);

if($row['balance'] < $amount){
throw new Exception("Insufficient Balance");
}

mysqli_query($conn,"UPDATE accounts SET balance = balance-$amount WHERE account_id=$user_id");

mysqli_query($conn,"UPDATE accounts SET balance = balance+$amount WHERE account_id=$merchant_id");

mysqli_query($conn,"INSERT INTO transactions(sender_id,receiver_id,amount,status)
VALUES($user_id,$merchant_id,$amount,'SUCCESS')");

mysqli_commit($conn);

$message="Payment Successful";

}

catch(Exception $e){

mysqli_rollback($conn);

mysqli_query($conn,"INSERT INTO transactions(sender_id,receiver_id,amount,status)
VALUES($user_id,$merchant_id,$amount,'FAILED')");

$message="Payment Failed";

}

}

$accounts=mysqli_query($conn,"SELECT * FROM accounts");
$history=mysqli_query($conn,"SELECT * FROM transactions ORDER BY transaction_date DESC");

?>

<!DOCTYPE html>
<html>
<head>
<title>Payment Dashboard</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins;
}

body{
min-height:100vh;
background:linear-gradient(130deg,#020617,#0f172a,#1e293b);
display:flex;
justify-content:center;
align-items:center;
color:white;
overflow:hidden;
}

/* floating glow */

body::before{
content:"";
position:absolute;
width:600px;
height:600px;
background:#00f7ff;
filter:blur(180px);
opacity:.4;
animation:move1 12s infinite alternate;
}

body::after{
content:"";
position:absolute;
width:500px;
height:500px;
background:#6366f1;
filter:blur(160px);
opacity:.4;
animation:move2 10s infinite alternate;
}

@keyframes move1{
0%{transform:translate(-200px,-200px)}
100%{transform:translate(200px,200px)}
}

@keyframes move2{
0%{transform:translate(200px,-200px)}
100%{transform:translate(-200px,200px)}
}

/* glass container */

.container{
width:1000px;
padding:35px;
background:rgba(255,255,255,0.06);
border-radius:20px;
backdrop-filter:blur(20px);
border:1px solid rgba(255,255,255,0.2);
box-shadow:0 20px 60px rgba(0,0,0,.5);
animation:fade 1s ease;
}

h1{
text-align:center;
margin-bottom:25px;
}

.balance{
display:flex;
justify-content:space-around;
margin-bottom:25px;
}

.card{
background:rgba(255,255,255,0.08);
padding:20px;
border-radius:15px;
text-align:center;
width:200px;
transition:.3s;
}

.card:hover{
transform:translateY(-6px);
background:rgba(255,255,255,0.15);
}

/* payment form */

form{
text-align:center;
margin-bottom:25px;
}

input{
padding:10px;
border:none;
border-radius:8px;
margin-right:10px;
}

button{
padding:10px 18px;
border:none;
border-radius:8px;
background:#00f7ff;
cursor:pointer;
font-weight:600;
}

button:hover{
transform:scale(1.05);
}

/* table */

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:12px;
text-align:center;
}

th{
background:rgba(255,255,255,0.1);
}

tr:hover{
background:rgba(255,255,255,0.08);
}

@keyframes fade{
from{opacity:0;transform:translateY(30px)}
to{opacity:1;transform:translateY(0)}
}

.message{
text-align:center;
margin-bottom:15px;
color:#00f7ff;
font-weight:500;
}

</style>
</head>

<body>

<div class="container">

<h1>Payment Simulation</h1>

<div class="balance">

<?php
while($acc=mysqli_fetch_assoc($accounts))
{
?>

<div class="card">
<h3><?php echo $acc['name']; ?></h3>
<p>₹ <?php echo $acc['balance']; ?></p>
</div>

<?php
}
?>

</div>

<div class="message"><?php echo $message; ?></div>

<form method="POST">

<input type="number" name="amount" placeholder="Enter amount" required>

<button name="pay">Pay Merchant</button>

</form>

<h2 style="text-align:center;margin-bottom:10px;">Transaction History</h2>

<table>

<tr>
<th>ID</th>
<th>Sender</th>
<th>Receiver</th>
<th>Amount</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($history))
{
?>

<tr>
<td><?php echo $row['transaction_id']; ?></td>
<td><?php echo $row['sender_id']; ?></td>
<td><?php echo $row['receiver_id']; ?></td>
<td>₹ <?php echo $row['amount']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['transaction_date']; ?></td>
</tr>

<?php
}
?>

</table>

</div>

</body>
</html>