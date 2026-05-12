<?php
$conn = oci_connect("FTMS", "1234", "localhost/XEPDB1");

$q1 = oci_parse($conn,"SELECT COUNT(*) AS C FROM users1");
oci_execute($q1);
$totalUsers = oci_fetch_assoc($q1)['C'];

$q2 = oci_parse($conn,"SELECT COUNT(*) AS C FROM users1 WHERE role='Freelancer'");
oci_execute($q2);
$totalFreelancers = oci_fetch_assoc($q2)['C'];

$q3 = oci_parse($conn,"SELECT COUNT(*) AS C FROM users1 WHERE role='Client'");
oci_execute($q3);
$totalClients = oci_fetch_assoc($q3)['C'];

$q4 = oci_parse($conn,"SELECT COUNT(*) AS C FROM payments WHERE status='SUCCESS'");
oci_execute($q4);
$pending = oci_fetch_assoc($q4)['C'];

$q5 = oci_parse($conn,"SELECT NVL(SUM(amount*0.10),0) AS E FROM payments WHERE status='SUCCESS'");
oci_execute($q5);
$earnings = oci_fetch_assoc($q5)['E'];

$query = "SELECT client_username, freelancer_email, amount,transaction_id, payment_date, status 
          FROM payments";

$stmt = oci_parse($conn, $query);
oci_execute($stmt);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background:#efe6ff;
}

.header{
    background:linear-gradient(90deg,#6a11cb,#4a1d88);
    color:white;
    padding:18px;
    text-align:center;
    font-size:26px;
    font-weight:bold;
    letter-spacing:1px;
}

.container{
    width:90%;
    margin:20px auto;
}

.cards{
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:15px;
    margin-bottom:30px;
}

.card{
    background:white;
    padding:15px;
    border-radius:12px;
    text-align:center;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
}

.card h2{
    margin:5px 0;
    color:#6a11cb;
}

.card p{
    margin:0;
    font-size:14px;
    color:#555;
}

.section-title{
    font-size:22px;
    margin-bottom:10px;
    color:#4a1d88;
    font-weight:bold;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:10px;
    overflow:hidden;
}

th{
    background:#6a11cb;
    color:white;
    padding:10px;
    font-size:14px;
}

td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #ddd;
    font-size:13px;
}

button{
    padding:6px 12px;
    background:#6a11cb;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#4a1d88;
}

.status-ok{
    color:green;
    font-weight:bold;
}
</style>

</head>

<body>

<div class="header">
✨ SkillAura Admin Dashboard
</div>

<div class="container">

<div class="cards">
    <div class="card">
        <h2><?php echo $totalUsers; ?></h2>
        <p>Total Users</p>
    </div>
    <div class="card">
        <h2><?php echo $totalFreelancers; ?></h2>
        <p>Freelancers</p>
    </div>
    <div class="card">
        <h2><?php echo $totalClients; ?></h2>
        <p>Clients</p>
    </div>
    <div class="card">
        <h2><?php echo $pending; ?></h2>
        <p>Pending Releases</p>
    </div>
    <div class="card">
        <h2>₹ <?php echo $earnings; ?></h2>
        <p>Earnings</p>
    </div>
</div>

<div class="section-title">
💳 Payment Verification & Release
</div>

<table>

<tr>
<th>Client</th>
<th>Freelancer</th>
<th>Amount</th>
<th>Txn ID</th>
<th>Date</th>
<th>Commission</th>
<th>Payable</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
while($row = oci_fetch_assoc($stmt)){

$amount = $row['AMOUNT'];
$commission = $amount * 0.10;
$payable = $amount - $commission;
$status = trim($row['STATUS']);
?>

<tr>

<td><?php echo $row['CLIENT_USERNAME']; ?></td>
<td><?php echo $row['FREELANCER_EMAIL']; ?></td>
<td><?php echo $amount; ?></td>
<td><?php echo $row['TRANSACTION_ID'] ?? 'N/A'; ?></td>
<td><?php echo $row['PAYMENT_DATE'] ?? 'N/A'; ?></td>
<td><?php echo $commission; ?></td>
<td><?php echo $payable; ?></td>

<td>
<?php
if($status=="SUCCESS"){
    echo "<span style='color:orange;'>PENDING</span>";
}
else if($status=="RELEASED"){
    echo "<span class='status-ok'>RELEASED ✔</span>";
}
?>
</td>

<td>
<?php
if($status=="SUCCESS"){
?>
<a href="admin_payment.php?amount=<?php echo urlencode($amount); ?>&fuser=<?php echo urlencode($row['FREELANCER_EMAIL']); ?>">
<button>Release</button>
</a>
<?php
}
else{
    echo "-";
}
?>
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>