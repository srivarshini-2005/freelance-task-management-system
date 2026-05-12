<?php
session_start();

$conn = oci_connect("FTMS", "1234", "localhost/XEPDB1");

$amount = $_GET['amount'];
$fuser  = $_GET['fuser'];

if(isset($_POST['confirm'])){

    $method = $_POST['final_method'];
    $txn = "ADMIN".rand(1000,9999);

    $update = "UPDATE payments
               SET status='RELEASED',
                   transaction_id=:txn,
                   payment_method=:m,
                   payment_date=SYSDATE
               WHERE freelancer_email=:f
               AND amount=:a
               AND status='SUCCESS'";

    $stmt = oci_parse($conn,$update);

    oci_bind_by_name($stmt,":txn",$txn);
    oci_bind_by_name($stmt,":m",$method);
    oci_bind_by_name($stmt,":f",$fuser);
    oci_bind_by_name($stmt,":a",$amount);

    oci_execute($stmt);
    oci_commit($conn);

    echo "<script>
            document.addEventListener('DOMContentLoaded', function(){
                document.getElementById('loader').style.display='block';
                setTimeout(function(){
                    window.location='admin_dashboard.php';
                },2000);
            });
          </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Payment</title>

<style>
body{
    margin:0;
    font-family: Arial;
    background: #efe6ff;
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
    width:400px;
    margin:60px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}
h3{
    text-align:center;
    color:#4a1d88;
}
input, select{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:5px;
    border:1px solid #ccc;
}
button{
    width:100%;
    padding:10px;
    background:#6a11cb;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}
.section{
    display:none;
}
.loader{
    display:none;
    text-align:center;
    margin-top:20px;
}
.spinner{
    border:6px solid #eee;
    border-top:6px solid #6a11cb;
    border-radius:50%;
    width:40px;
    height:40px;
    margin:auto;
    animation:spin 1s linear infinite;
}
@keyframes spin{
    100%{ transform:rotate(360deg); }
}
</style>

<script>
function showMethod(){
    var m = document.getElementById("method").value;
    document.getElementById("upi").style.display="none";
    document.getElementById("card").style.display="none";

    if(m=="UPI"){
        document.getElementById("upi").style.display="block";
    }
    if(m=="CARD"){
        document.getElementById("card").style.display="block";
    }

    document.getElementById("final_method").value = m;
}
</script>

</head>

<body>

<div class="header">
Admin Payment Release
</div>

<div class="container">

<h3>Release Payment</h3>

<p><b>Freelancer:</b> <?php echo $fuser; ?></p>
<p><b>Total Amount:</b> ₹ <?php echo $amount; ?></p>

<?php
$commission = $amount * 0.10;
$payable = $amount - $commission;
?>

<p><b>Commission (10%):</b> ₹ <?php echo $commission; ?></p>
<p><b>Payable:</b> ₹ <?php echo $payable; ?></p>

<form method="post">

<select id="method" onchange="showMethod()">
    <option value="">Select Method</option>
    <option value="UPI">UPI</option>
    <option value="CARD">Card</option>
</select>

<input type="hidden" name="final_method" id="final_method">

<div id="upi" class="section">
    <input type="text" placeholder="Enter UPI ID">
</div>

<div id="card" class="section">
    <input type="text" placeholder="Card Number">
    <input type="text" placeholder="Expiry">
    <input type="password" placeholder="CVV">
</div>

<button name="confirm">Confirm Payment</button>

</form>

<div id="loader" class="loader">
    <div class="spinner"></div>
    <p>Processing Payment...</p>
</div>

</div>

</body>
</html>