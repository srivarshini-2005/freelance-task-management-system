<?php
if(!isset($_GET['username'])){
    die("Access Denied");
}

$username = $_GET['username'];
$selectedCategory = isset($_GET['category']) ? $_GET['category'] : "";
$bidProject = isset($_GET['bid']) ? $_GET['bid'] : "";

$conn = oci_connect("FTMS", "1234", "localhost:1521/XEPDB1");
if (!$conn) {
    $e = oci_error();
    die("Connection failed: " . $e['message']);
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $taskId = $_POST["taskId"];
    $bidAmount = $_POST["bidAmount"];
    $proposal = $_POST["proposal"];

    $check = "SELECT COUNT(*) AS CNT 
          FROM bids 
          WHERE task_id = :t AND fuser = :f";

         $checkStmt = oci_parse($conn, $check);
         oci_bind_by_name($checkStmt, ":t", $taskId);
         oci_bind_by_name($checkStmt, ":f", $username);
         oci_execute($checkStmt);

        $rowCheck = oci_fetch_array($checkStmt, OCI_ASSOC);
   
    if($rowCheck['CNT'] > 0){

    echo "<script>alert('You already bid for this project');</script>";

    } else {

    $insert = "INSERT INTO bids(task_id, bid_amount, proposal, fuser, status)
               VALUES(:t, :b, :p, :f, 'PENDING')";

    $stmt = oci_parse($conn, $insert);
    oci_bind_by_name($stmt, ":t", $taskId);
    oci_bind_by_name($stmt, ":b", $bidAmount);
    oci_bind_by_name($stmt, ":p", $proposal);
    oci_bind_by_name($stmt, ":f", $username);
    oci_execute($stmt);

    echo "<script>alert('Bid Submitted Successfully');</script>";
}
}


if($selectedCategory != ""){
    $sql = "SELECT id, title, description, budget, category, deadline
FROM tasks
WHERE category = :cat
AND id NOT IN (
    SELECT task_id 
    FROM bids 
    WHERE status IN ('ACCEPTED','IN_PROGRESS','COMPLETED','PAID')
)
ORDER BY id DESC";
    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ":cat", $selectedCategory);
} else {
    
    $sql = "SELECT id, title, description, budget, category, deadline
            FROM tasks t WHERE NOT EXISTS ( SELECT 1 FROM bids b WHERE b.task_id = t.id AND b.status IN ('ACCEPTED','IN_PROGRESS','COMPLETED','PAID'))
            ORDER BY id DESC ";
    $stid = oci_parse($conn, $sql);
}
oci_execute($stid);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Browse Projects</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background: #e2caff;
}

header{
    background:linear-gradient(90deg,#6b24b2,#8e44ad);
    color:white;
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:22px;
    font-weight:bold;
    margin:0;font-family: Viner Hand ITC ;font-size: 25px;
}

.filter-form{
    display:flex;
    gap:10px;
    align-items:center;
}

.filter-form select{
    padding:7px 10px;
    border-radius:6px;
    border:none;
}

.filter-form button{
    background:white;
    color:#6b24b2;
    border:none;
    padding:7px 14px;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
}

.filter-form button:hover{
    background:#f2f2f2;
}


.container{
    max-width:950px;
    margin:40px auto;
}

.card{
    background:white;
    padding:25px;
    border-radius:14px;
    border:2px solid #b68bf3;
    margin-bottom:30px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    transition:0.2s;
}

.card:hover{
    transform:translateY(-3px);
}

.card h3{
    margin-top:0;
    color:#6b24b2;
}

.description{
    color:#555;
    margin:12px 0;
    line-height:1.5;
}

.info-row{
    display:flex;
    justify-content:space-between;
    margin-top:10px;
    font-size:14px;
    color:#666;
}

.bid-btn{
    margin-top:18px;
    background:#6b24b2;
    color:white;
    border:none;
    padding:9px 18px;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
}

.bid-btn:hover{
    background:#4a148c;
}


.bid-form{
    margin-top:20px;
    padding-top:15px;
    border-top:1px solid #eee;
}

.bid-form input,
.bid-form textarea{
    width:100%;
    padding:8px;
    margin-top:6px;
    margin-bottom:12px;
    border-radius:6px;
    border:1px solid #ccc;
}

.bid-form textarea{
    resize:none;
    height:80px;
}
</style>
</head>

<body>

<header>
    <div class="logo">✨ Skillaura</div>

    <form method="GET" class="filter-form">
        <input type="hidden" name="username" value="<?php echo $username; ?>">

        <select name="category">
            <option value="">All Categories</option>
            <option value="Web Development">Web Development</option>
            <option value="App Development">App Development</option>
            <option value="UI / UX Design">UI/UX Design</option>
            <option value="Content Writing">Content Writing</option>
            <option value="Digital Marketing">Digital Marketing</option>
        </select>

        <button type="submit">Filter</button>
    </form>
    <a href="http://localhost:8080/FTMS/dashboard.jsp" style="margin-left:15px;font-size:20px;text-decoration:none;color:white;">🏠</a>
</header>

<div class="container">

<?php
while ($row = oci_fetch_array($stid, OCI_ASSOC)) {

    $desc = $row['DESCRIPTION'];
    if (is_object($desc)) {
        $desc = $desc->load();
    }
    $taskId = $row['ID'];

    $bidSql = "SELECT COUNT(*) AS TOTAL_BIDS, MIN(bid_amount) AS LOWEST_BID 
           FROM bids 
           WHERE task_id = :tid";

    $bidStmt = oci_parse($conn, $bidSql);
    oci_bind_by_name($bidStmt, ":tid", $taskId);
    oci_execute($bidStmt);

    $bidData = oci_fetch_array($bidStmt, OCI_ASSOC);

    $totalBids = isset($bidData['TOTAL_BIDS']) ? $bidData['TOTAL_BIDS'] : 0;
    $lowestBid = isset($bidData['LOWEST_BID']) ? $bidData['LOWEST_BID'] : null;

?>

<div class="card">

    <h3><?php echo $row['TITLE']; ?></h3>

    <div class="description"><?php echo $desc; ?></div>

    <div class="info-row">
    <div><strong>Budget:</strong> ₹<?php echo $row['BUDGET']; ?></div>
    <div><strong>Category:</strong> <?php echo $row['CATEGORY']; ?></div>
    <div><strong>Deadline:</strong> <?php echo $row['DEADLINE']; ?></div>
</div>

<div class="info-row">
    <div><strong>Total Bids:</strong> <?php echo $totalBids; ?></div>
    <div>
        <strong>Lowest Bid:</strong>
        <?php 
        if($lowestBid){
            echo "₹".$lowestBid;
        } else {
            echo "No bids yet";
        }
        ?>
    </div>
</div>

    <?php if($bidProject == $row['ID']) { ?>

        <div class="bid-form">
            <form method="POST">
                <input type="hidden" name="taskId" value="<?php echo $row['ID']; ?>">

                <label>Your Bid</label>
                <input type="number" name="bidAmount" required>

                <label>Your Proposal</label>
                <textarea name="proposal" required></textarea>

                <button type="submit" class="bid-btn">Submit Bid</button>
            </form>
        </div>

    <?php } else { ?>

        <a href="browseProjects.php?username=<?php echo $username; ?>&category=<?php echo $selectedCategory; ?>&bid=<?php echo $row['ID']; ?>">
            <button class="bid-btn">Bid Now</button>
        </a>

    <?php } ?>

</div>

<?php } ?>

</div>

</body>
</html>