<?php
$conn = mysqli_connect("localhost","root","","task6");

/* Summary Data */
$totalLogs = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM account_logs"))['total'];

$todayLogs = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as today FROM account_logs WHERE DATE(log_time)=CURDATE()"))['today'];

$netChange = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(new_balance-IFNULL(old_balance,0)) as net FROM account_logs"))['net'];

/* Data Tables */
$daily = mysqli_query($conn,"SELECT * FROM daily_activity ORDER BY date DESC");
$logs = mysqli_query($conn,"SELECT * FROM account_logs ORDER BY log_time DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Audit Dashboard</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Poppins;
}

body{
background:linear-gradient(130deg,#020617,#0f172a,#1e293b);
min-height:100vh;
color:white;
display:flex;
justify-content:center;
align-items:center;
overflow:hidden;
}

/* glow animation */

body::before{
content:"";
position:absolute;
width:600px;
height:600px;
background:#00f7ff;
filter:blur(180px);
opacity:.3;
animation:move1 10s infinite alternate;
}

body::after{
content:"";
position:absolute;
width:500px;
height:500px;
background:#6366f1;
filter:blur(160px);
opacity:.3;
animation:move2 12s infinite alternate;
}

@keyframes move1{
0%{transform:translate(-200px,-200px)}
100%{transform:translate(200px,200px)}
}

@keyframes move2{
0%{transform:translate(200px,-200px)}
100%{transform:translate(-200px,200px)}
}

/* container */

.container{
width:1100px;
padding:30px;
background:rgba(255,255,255,0.06);
border-radius:20px;
backdrop-filter:blur(20px);
border:1px solid rgba(255,255,255,0.2);
box-shadow:0 20px 60px rgba(0,0,0,.5);
animation:fade 1s ease;
z-index:2;
}

h1{
text-align:center;
margin-bottom:20px;
}

/* cards */

.cards{
display:flex;
justify-content:space-between;
margin-bottom:25px;
}

.card{
width:30%;
padding:20px;
border-radius:15px;
background:rgba(255,255,255,0.08);
text-align:center;
transition:.3s;
}

.card:hover{
transform:translateY(-6px);
background:rgba(255,255,255,0.15);
}

/* tables */

table{
width:100%;
border-collapse:collapse;
margin-top:10px;
margin-bottom:20px;
}

th,td{
padding:10px;
text-align:center;
}

th{
background:rgba(255,255,255,0.1);
}

tr:hover{
background:rgba(255,255,255,0.08);
}

/* animation */

@keyframes fade{
from{opacity:0;transform:translateY(30px)}
to{opacity:1;transform:translateY(0)}
}

</style>
</head>

<body>

<div class="container">

<h1>Audit Dashboard</h1>

<div class="cards">

<div class="card">
<h3>Total Logs</h3>
<p><?php echo $totalLogs; ?></p>
</div>

<div class="card">
<h3>Today's Activity</h3>
<p><?php echo $todayLogs; ?></p>
</div>

<div class="card">
<h3>Net Change</h3>
<p>₹ <?php echo $netChange; ?></p>
</div>

</div>

<h2>Daily Activity Report</h2>

<table>
<tr>
<th>Date</th>
<th>Total Transactions</th>
<th>Net Change</th>
</tr>

<?php while($row=mysqli_fetch_assoc($daily)){ ?>
<tr>
<td><?php echo $row['date']; ?></td>
<td><?php echo $row['total_transactions']; ?></td>
<td><?php echo $row['net_change']; ?></td>
</tr>
<?php } ?>

</table>

<h2>All Logs</h2>

<table>
<tr>
<th>ID</th>
<th>Account</th>
<th>Action</th>
<th>Old</th>
<th>New</th>
<th>Time</th>
</tr>

<?php while($row=mysqli_fetch_assoc($logs)){ ?>
<tr>
<td><?php echo $row['log_id']; ?></td>
<td><?php echo $row['account_id']; ?></td>
<td><?php echo $row['action_type']; ?></td>
<td><?php echo $row['old_balance']; ?></td>
<td><?php echo $row['new_balance']; ?></td>
<td><?php echo $row['log_time']; ?></td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>