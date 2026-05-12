<?php

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

$conn = oci_connect("FTMS", "1234", "localhost/XEPDB1");

if (!$conn) {
    $e = oci_error();
    die("Connection failed: " . $e['message']);
}

if(!isset($_GET['username'])){
    die("Access Denied");
}

$currentUser = $_GET['username'];

if(isset($_POST['start'])){
    $bidId = $_POST['bidId'];

    $sql = "UPDATE bids SET status='IN_PROGRESS' WHERE id=:id";
    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ":id", $bidId);
    oci_execute($stmt, OCI_COMMIT_ON_SUCCESS);
}

if(isset($_POST['upload'])){

    $bidId = $_POST['bidId'];
    $driveLink = $_POST['drive_link'];

    $sql = "UPDATE bids
            SET status='COMPLETED',
                work_file=:wf,
                revision_message=NULL
            WHERE id=:id";

    $stmt = oci_parse($conn, $sql);
    oci_bind_by_name($stmt, ":wf", $driveLink);
    oci_bind_by_name($stmt, ":id", $bidId);
    oci_execute($stmt, OCI_COMMIT_ON_SUCCESS);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Projects</title>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#e5caff;
}
.header{
    background:#6a11cb;
    padding:20px;
    color:white;
    text-align:center;
    font-size:24px;
    font-weight:bold;
}
.container{
    width:90%;
    margin:30px auto;
}
table{
    width:100%;
    border-collapse: collapse;
    background:white;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}
th{
    background:#6a11cb;
    color:white;
    padding:12px;
}
td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}
tr:hover{
    background:#f1f1f1;
}
button{
    padding:6px 12px;
    border:none;
    border-radius:4px;
    cursor:pointer;
    color:white;
}
.start-btn{
    background:#28a745;
}
.complete-btn{
    background:#007bff;
}
.badge{
    padding:5px 10px;
    border-radius:20px;
    color:white;
    font-size:13px;
}
.accepted{ background:orange; }
.progress{ background:#17a2b8; }
.completed{ background:#28a745; }

input[type="text"]{
    padding:5px;
    width:200px;
}
</style>
</head>

<body>

<div class="header">
Freelancer Project Dashboard
<a href="http://localhost:8080/FTMS/dashboard.jsp" style="margin-left:15px;font-size:20px;text-decoration:none;color:white;">🏠</a>
</div>

<div class="container">

<table>
<tr>
<th>Title</th>
<th>Budget</th>
<th>Deadline</th>
<th>Freelancer</th>
<th>Bid Amount</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php

$query = "SELECT t.title,
                 t.budget,
                 t.deadline,
                 b.id,
                 b.bid_amount,
                 TRIM(UPPER(b.status)) AS status,
                 b.work_file,
                 b.revision_message
          FROM tasks t
          JOIN bids b ON t.id = b.task_id
          WHERE b.fuser = :usr
          AND TRIM(UPPER(b.status)) IN ('ACCEPTED','IN_PROGRESS','COMPLETED','PAID')";

$stmt = oci_parse($conn, $query);
oci_bind_by_name($stmt, ":usr", $currentUser);
oci_execute($stmt, OCI_NO_AUTO_COMMIT);

$hasData = false;

while ($row = oci_fetch_assoc($stmt)) {

$hasData = true;

$status = strtoupper(trim($row['STATUS']));
?>

<tr>

<td><?php echo $row['TITLE']; ?></td>
<td><?php echo $row['BUDGET']; ?></td>
<td><?php echo date('d-M-Y', strtotime($row['DEADLINE'])); ?></td>
<td><?php echo $currentUser; ?></td>
<td><?php echo $row['BID_AMOUNT']; ?></td>

<td>

<?php
if($status=="ACCEPTED"){
echo "<span class='badge accepted'>ACCEPTED</span>";
}
elseif($status=="IN_PROGRESS"){
echo "<span class='badge progress'>IN PROGRESS</span>";
}
elseif($status=="COMPLETED"){
echo "<span class='badge completed'>COMPLETED</span>";
}
elseif($status=="PAID"){
echo "<span class='badge completed'>PAID</span>";
}
?>

</td>

<td>

<?php if($status=="ACCEPTED"){ ?>

<form method="post">
<input type="hidden" name="bidId" value="<?php echo $row['ID']; ?>">
<button class="start-btn" name="start">Start Work</button>
</form>

<?php } ?>

<?php if($status=="IN_PROGRESS"){ 

if(!empty($row['REVISION_MESSAGE'])){
echo "<b style='color:red;'>Client Revision:</b><br>".$row['REVISION_MESSAGE']."<br><br>";
}
?>

<form method="post">
<input type="hidden" name="bidId" value="<?php echo $row['ID']; ?>">
<input type="text" name="drive_link" placeholder="Paste Google Drive Link" required>
<br><br>
<button class="complete-btn" name="upload">Submit & Complete</button>
</form>

<?php } ?>

<?php if($status=="COMPLETED" || $status=="PAID"){ ?>

<a href="<?php echo $row['WORK_FILE']; ?>" target="_blank">
View Submitted Work
</a>

<?php } ?>

</td>

</tr>

<?php } ?>

<?php if(!$hasData){ ?>

<tr>
<td colspan="7">No Projects Found</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>