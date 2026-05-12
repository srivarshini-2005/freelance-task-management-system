<?php
session_start();
$conn=oci_connect("FTMS","1234","localhost/XEPDB1");
$username=$_GET['username'];
$amount=$_GET['amount'];
$fuser=$_GET['fuser'];
$task_id=$_GET['task_id'];
if(isset($_POST['generate_otp'])){
$_SESSION['otp']=rand(100000,999999);
echo "<script>alert('Your OTP is: ".$_SESSION['otp']."');</script>";
}
if(isset($_POST['verify'])){
if($_POST['otp']==$_SESSION['otp']){
$method=$_POST['final_method'];
$txn_id="TXN".rand(10000,99999);
$insert="INSERT INTO payments(task_id,client_username,freelancer_email,amount,payment_method,transaction_id,payment_date,status)VALUES(:task,:client,:free,:amt,:method,:txn,SYSDATE,'SUCCESS')";
$stmt1=oci_parse($conn,$insert);
oci_bind_by_name($stmt1,":task",$task_id);
oci_bind_by_name($stmt1,":client",$username);
oci_bind_by_name($stmt1,":free",$fuser);
oci_bind_by_name($stmt1,":amt",$amount);
oci_bind_by_name($stmt1,":method",$method);
oci_bind_by_name($stmt1,":txn",$txn_id);
oci_execute($stmt1);
$update="UPDATE bids SET status='PAID' WHERE task_id=:task AND fuser=:free AND bid_amount=:amt";
$stmt2=oci_parse($conn,$update);
oci_bind_by_name($stmt2,":task",$task_id);
oci_bind_by_name($stmt2,":free",$fuser);
oci_bind_by_name($stmt2,":amt",$amount);
oci_execute($stmt2);
oci_commit($conn);
echo "<script>window.onload=function(){document.getElementById('loader').style.display='block';setTimeout(function(){window.location='viewbids.php?username=$username';},3000);}</script>";
}else{echo "<script>alert('Invalid OTP');</script>";}
}
?>
<!DOCTYPE html>
<html>
<head>
<title>SkillAura Secure Payment</title>
<style>
body{margin:0;font-family:'Segoe UI',sans-serif;background:#d8bcff;}
.header{background:rgb(74,29,136);color:white;padding:20px;text-align:center;font-size:24px;font-weight:bold;}
.container{width:900px;margin:40px auto;display:flex;gap:30px;align-items:flex-start;}
.left-card{flex:2;background:white;padding:25px;border-radius:12px;box-shadow:0 5px 15px rgba(0,0,0,0.15);}
.right-card{flex:1;background:white;padding:25px;border-radius:12px;box-shadow:0 5px 15px rgba(0,0,0,0.15);position:sticky;top:30px;height:fit-content;}
h3{margin-top:0;color:#4a1d88;}
label{font-weight:600;font-size:14px;}
input,select{width:100%;padding:10px;margin:8px 0 15px 0;border-radius:6px;border:1px solid #ccc;font-size:14px;}
input:focus,select:focus{outline:none;border-color:#6a11cb;}
button{width:100%;padding:12px;background:#6a11cb;color:white;border:none;border-radius:6px;font-size:15px;cursor:pointer;transition:0.3s;}
button:hover{background:#4a1d88;}
.section{display:none;}
.summary-item{margin-bottom:15px;font-size:15px;}
.summary-item span{font-weight:bold;}
.total{font-size:18px;font-weight:bold;color:#4a1d88;margin-top:20px;}
.loader{display:none;text-align:center;margin-top:20px;}
.spinner{border:6px solid #eee;border-top:6px solid #6a11cb;border-radius:50%;width:50px;height:50px;margin:auto;animation:spin 1s linear infinite;}
@keyframes spin{100%{transform:rotate(360deg);}}
</style>
<script>
function showMethod(){
var method=document.getElementById("method").value;
document.getElementById("upi_section").style.display="none";
document.getElementById("card_section").style.display="none";
document.getElementById("netbank_section").style.display="none";
if(method=="UPI"){document.getElementById("upi_section").style.display="block";}
if(method=="CARD"){document.getElementById("card_section").style.display="block";}
if(method=="NETBANKING"){document.getElementById("netbank_section").style.display="block";}
document.getElementById("final_method").value=method;
}
</script>
</head>
<body>
<div class="header">SkillAura Secure Payment Gateway</div>
<div class="container">
<div class="left-card">
<h3>Payment Details</h3>
<form method="post">
<label>Select Payment Method</label>
<select name="method" id="method" onchange="showMethod()">
<option value="">-- Select Method --</option>
<option value="UPI">UPI</option>
<option value="CARD">Credit / Debit Card</option>
<option value="NETBANKING">Net Banking</option>
</select>
<input type="hidden" name="final_method" id="final_method">
<div id="upi_section" class="section">
<label>Enter UPI ID</label>
<input type="text" placeholder="example@upi">
<label>Scan QR to Pay</label>
<div style="text-align:center;margin-top:5px;padding:5px;">
<img src="qr5.png">
</div>
</div>
<div id="card_section" class="section">
<label>Card Number</label>
<input type="text" maxlength="16">
<label>Expiry (MM/YY)</label>
<input type="text">
<label>CVV</label>
<input type="password" maxlength="3">
</div>

<div id="netbank_section" class="section">
<label>Select Bank</label>
<select>
<option>SBI</option>
<option>HDFC</option>
<option>ICICI</option>
<option>Axis Bank</option>
<option>Indian Bank</option>
</select>

<label>Customer ID</label>
<input type="text" placeholder="Enter Customer ID">

<label>Account Number</label>
<input type="text" placeholder="Enter Account Number">
</div>

<br>
<button name="generate_otp">Confirm Payment</button><br><br>
<label>Enter OTP</label>
<input type="text" name="otp">
<button name="verify">Verify OTP & Complete Payment</button>
</form>
<div id="loader" class="loader">
<div class="spinner"></div>
<p>Processing Payment... Please wait</p>
</div>
</div>
<div class="right-card">
<h3>Task Summary</h3>
<div class="summary-item">Client:<span><?php echo $username; ?></span></div>
<div class="summary-item">Freelancer:<span><?php echo $fuser; ?></span></div>
<div class="summary-item">Platform:<span>SkillAura Pvt Ltd</span></div>
<div class="summary-item">Project ID:<span><?php echo $task_id; ?></span></div>
<hr>
<div class="total">Total Amount: ₹ <?php echo $amount; ?></div>
</div>
</div>
</body>
</html>