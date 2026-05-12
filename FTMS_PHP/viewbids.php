<?php
$conn = oci_connect("FTMS", "1234", "localhost/XEPDB1");
if (!$conn) {
    $e = oci_error();
    die("Connection failed: " . $e['message']);
}

if(isset($_GET['username'])){
    $currentUser = $_GET['username'];
}else{
    die("Access Denied - Username Missing");
}

if(isset($_GET['ajax']) && $_GET['ajax']=="1"){

    $statusFilter = $_GET['status'];

    $query = "SELECT t.id AS TASK_ID, t.title, t.budget, t.deadline,
              b.id AS BID_ID, b.bid_amount, TRIM(b.status) AS status, b.work_file, b.fuser
              FROM tasks t
              JOIN bids b ON t.id = b.task_id
              WHERE t.username = :usr";

    if($statusFilter != "ALL"){
        $query .= " AND TRIM(b.status) = :status";
    }

    $stmt = oci_parse($conn, $query);
    oci_bind_by_name($stmt, ":usr", $currentUser);

    if($statusFilter != "ALL"){
        oci_bind_by_name($stmt, ":status", $statusFilter);
    }

    oci_execute($stmt);

    while ($row = oci_fetch_assoc($stmt)) {
        echo "<tr>";
        echo "<td>".$row['TITLE']."</td>";
        echo "<td>".$row['BUDGET']."</td>";
        echo "<td>".date('d-M-Y', strtotime($row['DEADLINE']))."</td>";
        echo "<td>".$row['FUSER']."</td>";
        echo "<td>".$row['BID_AMOUNT']."</td>";
        echo "<td>";

        $status = trim($row['STATUS']);

        if($status=="ACCEPTED"){
            echo "<span class='badge accepted'>ACCEPTED</span>";
        }
        elseif($status=="IN_PROGRESS"){
            echo "<span class='badge progress'>IN PROGRESS</span>";
        }
        elseif($status=="COMPLETED"){
            echo "<span class='badge completed'>COMPLETED</span><br><br>";

            if(!empty($row['WORK_FILE'])){
                echo "<a href='".$row['WORK_FILE']."' target='_blank'>View Submitted Work</a><br><br>";
            }

            echo "<a href='Payment.php?username=".$currentUser.
            "&amount=".$row['BID_AMOUNT'].
            "&fuser=".$row['FUSER'].
            "&task_id=".$row['TASK_ID']."'>
            <button>Pay Now</button></a>";
        }
        elseif($status=="PAID"){
            echo "<span class='badge paid'>PAID ✔</span><br><br>";

            if(!empty($row['WORK_FILE'])){
                echo "<a href='".$row['WORK_FILE']."' target='_blank'>View Submitted Work</a>";
            }
        }

        echo "</td></tr>";
    }

    exit();
}

if(isset($_POST['pay'])){

    $bidId = $_POST['bid_id'];

    $update = "UPDATE bids 
               SET status='PAID'
               WHERE id=:bid";

    $stmtPay = oci_parse($conn, $update);

    oci_bind_by_name($stmtPay, ":bid", $bidId);

    oci_execute($stmtPay);
    oci_commit($conn);

    echo "<script>alert('Payment Successful!');</script>";
}

if(isset($_POST['revision'])){

    $bidId = $_POST['bid_id'];
    $msg   = $_POST['revision_msg'];

    $update = "UPDATE bids
           SET status='IN_PROGRESS',
               revision_message=:msg,
               revision_count = NVL(revision_count,0) + 1,
               work_file = NULL
           WHERE id=:bid";

    $stmtRev = oci_parse($conn, $update);

    oci_bind_by_name($stmtRev, ":msg", $msg);
    oci_bind_by_name($stmtRev, ":bid", $bidId);

    oci_execute($stmtRev);
    oci_commit($conn);

    echo "<script>alert('Revision Requested');</script>";
}

$showXML = isset($_GET['xml']);
?>
<!DOCTYPE html>
<html>
<head>
<title>SkillAura - Project Progress</title>

<style>
body{
    font-family: Arial;
    background:#d8bcff;
    margin:0;
}
.header{
    background: rgb(74, 29, 136);
    color:white;
    padding:20px;
    font-size:22px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.title{
    text-align:left;
}
.filter-box select{
    padding:8px;
    border-radius:5px;
    border:none;
}
.container{
    width:90%;
    margin:30px auto;
}
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}
th{
    background:#6a11cb;
    color:white;
    padding:10px;
}
td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #ddd;
}
tr:hover{
    background:#f1f1f1;
}
button{
    padding:8px 15px;
    background:#6a11cb;
    color:white;
    border:none;
    border-radius:4px;
    cursor:pointer;
}
select{
    padding:8px;
    border-radius:5px;
    border:1px solid #ccc;
}
.xml-box{
    background:black;
    color:#00ff00;
    padding:20px;
    margin-top:20px;
    white-space:pre-wrap;
    font-family:monospace;
}
.badge{
    padding:5px 10px;
    border-radius:20px;
    color:white;
    font-size:13px;
}
.completed{ background:#28a745; }
.progress{ background:#17a2b8; }
.accepted{ background:orange; }
.paid{ background:#4CAF50; }
</style>
</head>
<body>
    
<div class="header">
    <div class="title">SkillAura - Project Progress Dashboard</div>
    <div class="filter-box">
        <select onchange="filterStatus(this.value)">
            <option value="ALL">All</option>
            <option value="ACCEPTED">Accepted</option>
            <option value="IN_PROGRESS">In Progress</option>
            <option value="COMPLETED">Completed</option>
            <option value="PAID">Paid</option>
        </select>
        <a href="http://localhost:8080/FTMS/dashboard.jsp" style="margin-left:15px;font-size:20px;text-decoration:none;color:white;">🏠</a>
    </div>
</div>

<div class="container">

<a href="?username=<?php echo $currentUser; ?>&xml=1">
    <button>View XML Format</button>
</a>

<br><br>

<table>
<tr>
<th>Title</th>
<th>Budget</th>
<th>Deadline</th>
<th>Freelancer</th>
<th>Bid Amount</th>
<th>Status / Action</th>
</tr>

<tbody id="tableData">

<?php
$query = "SELECT t.id AS TASK_ID, t.title, t.budget, t.deadline,
          b.id AS BID_ID, b.bid_amount, TRIM(b.status) AS status, b.work_file, b.fuser
          FROM tasks t
          JOIN bids b ON t.id = b.task_id
          WHERE t.username = :usr 
          AND TRIM(b.status) IN ('ACCEPTED','IN_PROGRESS','COMPLETED','PAID')";

$stmt = oci_parse($conn, $query);
oci_bind_by_name($stmt, ":usr", $currentUser);
oci_execute($stmt);

while ($row = oci_fetch_assoc($stmt)) {
?>
<tr>
<td><?php echo $row['TITLE']; ?></td>
<td><?php echo $row['BUDGET']; ?></td>
<td><?php echo date('d-M-Y', strtotime($row['DEADLINE'])); ?></td>
<td><?php echo $row['FUSER']; ?></td>
<td><?php echo $row['BID_AMOUNT']; ?></td>
<td>
<?php
$status = trim($row['STATUS']);

if($status=="ACCEPTED"){
    echo "<span class='badge accepted'>ACCEPTED</span>";
}
elseif($status=="IN_PROGRESS"){
    echo "<span class='badge progress'>IN PROGRESS</span>";
}
elseif($status=="COMPLETED"){
    echo "<span class='badge completed'>COMPLETED</span><br><br>";

    if(!empty($row['WORK_FILE'])){
        echo "<a href='".$row['WORK_FILE']."' target='_blank'>View Submitted Work</a><br><br>";
    }

    echo "
    <form method='post' style='margin-bottom:10px'>
        <input type='hidden' name='bid_id' value='".$row['BID_ID']."'>
        <textarea name='revision_msg' placeholder='Enter revision instructions' required></textarea><br><br>
        <button name='revision'>Request Revision</button>
    </form>
    ";

    echo "<a href='Payment.php?username=".$currentUser.
     "&amount=".$row['BID_AMOUNT'].
     "&fuser=".$row['FUSER'].
     "&task_id=".$row['TASK_ID']."'>
     <button>Pay Now</button></a>";
}

elseif($status=="PAID"){
    echo "<span class='badge paid'>PAID ✔</span><br><br>";

    if(!empty($row['WORK_FILE'])){
        echo "<a href='".$row['WORK_FILE']."' target='_blank'>View Submitted Work</a>";
    }
}
?>
</td>
</tr>
<?php } ?>

</tbody>
</table>

<?php
if($showXML){
    $xml = new DOMDocument("1.0", "UTF-8");
    $xml->formatOutput = true;

    $root = $xml->createElement("SkillAuraProjects");
    $xml->appendChild($root);

    $stmt2 = oci_parse($conn, $query);
    oci_bind_by_name($stmt2, ":usr", $currentUser);
    oci_execute($stmt2);

    while ($row = oci_fetch_assoc($stmt2)) {
        $project = $xml->createElement("Project");
        $project->appendChild($xml->createElement("Title", $row['TITLE']));
        $project->appendChild($xml->createElement("Budget", $row['BUDGET']));
        $project->appendChild($xml->createElement("Deadline", $row['DEADLINE']));
        $project->appendChild($xml->createElement("BidAmount", $row['BID_AMOUNT']));
        $project->appendChild($xml->createElement("Status", $row['STATUS']));
        $project->appendChild($xml->createElement("Freelancer", $row['FUSER']));
        if(!empty($row['WORK_FILE'])){
            $project->appendChild($xml->createElement("WorkFile", $row['WORK_FILE']));
        }
        $root->appendChild($project);
    }

    echo "<div class='xml-box'>";
    echo htmlspecialchars($xml->saveXML());
    echo "</div>";
}
?>

</div>

<script>
function filterStatus(status){
    var xhr = new XMLHttpRequest();
    xhr.open("GET", "?username=<?php echo $currentUser; ?>&ajax=1&status=" + status, true);
    xhr.onload = function(){
        document.getElementById("tableData").innerHTML = this.responseText;
    };
    xhr.send();
}
</script>

</body>
</html>