<?php
$conn=oci_connect("FTMS","1234","localhost/XEPDB1");
$txn=$_GET['txn'];
$q="select * from payments where transaction_id = '$txn'";
$s=oci_parse($conn,$q);
oci_execute($s);
$r=oci_fetch_assoc($s);
if(!$r){
    die("Receipt not found");
}
?>

<html>
<head>
<title>Payment Receipt</title>
<style>
body{font-family:Seoge UI;background:#d8bcff;margin:0 }
.header{background:#4a1d88;color:White;text-align:cente;padding:20px;font-size:22px}  
.box{width:400px;margin:60px auto;background:white;padding:25px;border-radius:10px;box-shadow:0 5px 12px rgba(0,0,0,.2)} 
h3{text-align:center;color:#4a1d88;margin-top:0}
.row{margin:10px 0;font-size:15px}
span{font-weight:bold;color:#4a1d88}
button{width:100%;padding:10px;background:#6a11cb;color:white;border:none;border-radius:5px;margin-top:15px;cursor:pointer}
</style>
</head>
<body>
<div class="header">SkillAura Payment Receipt</div>
<div class="box">
<h3>Receipt</h3>
<div class="row">Transaction ID:
<span><?php echo $r['TRANSACTION_ID']; ?></span></div>
<div class="row">Client:
<span><?php echo $r['CLIENT_USERNAME']; ?></span></div>
<div class="row">Freelancer:
<span><?php echo
$r['FREELANCER_EMAIL']; ?></span></div>
<div class="row">Project ID:
<span><?php echo
$r['TASK_ID']; ?></span></div>
<div class="row">Amount:
<span><?php echo
$r['AMOUNT']; ?></span></div>
<div class="row">Date:
<span><?php echo
$r['PAYMENT_DATE']; ?></span></div>
<div class="row">Status:
<span><?php echo
$r['STATUS']; ?></span></div>

<button onclick="window.print()">Print Receipt</button>
</div>
</body>
</html>
