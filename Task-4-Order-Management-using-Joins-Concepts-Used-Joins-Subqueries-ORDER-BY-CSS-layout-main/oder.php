<?php
$conn = mysqli_connect("localhost","root","","order_system");

$sql = "SELECT 
customers.name,
products.product_name,
orders.quantity,
products.price,
(orders.quantity * products.price) AS total_price,
orders.order_date
FROM orders
JOIN customers ON orders.customer_id = customers.customer_id
JOIN products ON orders.product_id = products.product_id
ORDER BY orders.order_date DESC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Order History</title>

<style>

/* Google Font */
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

/* Background */

body{
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(120deg,#0f172a,#020617,#1e293b);
overflow:hidden;
color:white;
}

/* Floating gradient */

body::before{
content:"";
position:absolute;
width:600px;
height:600px;
background:linear-gradient(45deg,#00f7ff,#6366f1);
filter:blur(150px);
animation:float1 10s infinite alternate;
}

body::after{
content:"";
position:absolute;
width:500px;
height:500px;
background:linear-gradient(45deg,#38bdf8,#a78bfa);
filter:blur(160px);
animation:float2 12s infinite alternate;
}

@keyframes float1{
0%{transform:translate(-200px,-200px);}
100%{transform:translate(200px,200px);}
}

@keyframes float2{
0%{transform:translate(200px,-200px);}
100%{transform:translate(-200px,200px);}
}

/* Glass container */

.container{
width:90%;
max-width:1100px;
padding:30px;
background:rgba(255,255,255,0.06);
backdrop-filter:blur(18px);
border-radius:20px;
border:1px solid rgba(255,255,255,0.15);
box-shadow:0 10px 40px rgba(0,0,0,0.4);
animation:fadeIn 1.2s ease;
z-index:2;
}

/* Title */

h1{
text-align:center;
margin-bottom:25px;
font-weight:500;
}

/* Table */

table{
width:100%;
border-collapse:collapse;
}

th{
background:rgba(255,255,255,0.08);
padding:14px;
}

td{
padding:14px;
text-align:center;
border-bottom:1px solid rgba(255,255,255,0.08);
}

/* Hover effect */

tr{
transition:all .35s ease;
}

tr:hover{
background:rgba(255,255,255,0.08);
transform:scale(1.01);
}

/* Fade */

@keyframes fadeIn{
from{
opacity:0;
transform:translateY(40px);
}
to{
opacity:1;
transform:translateY(0);
}
}

</style>

</head>

<body>

<div class="container">

<h1>Customer Order History</h1>

<table>

<tr>
<th>Customer</th>
<th>Product</th>
<th>Quantity</th>
<th>Price</th>
<th>Total</th>
<th>Date</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['product_name']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td><?php echo $row['price']; ?></td>
<td><?php echo $row['total_price']; ?></td>
<td><?php echo $row['order_date']; ?></td>
</tr>

<?php
}
?>

</table>

</div>

</body>
</html>