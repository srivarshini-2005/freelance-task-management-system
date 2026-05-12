<?php
$conn=oci_connect("FTMS","1234","localhost/XEPDB1");
$user=$_GET['username'];

if(isset($_POST['save'])){
$q="UPDATE users1 SET name=:n,contact=:c,skill_or_company=:s WHERE email=:u";
$s=oci_parse($conn,$q);
oci_bind_by_name($s,":n",$_POST['name']);
oci_bind_by_name($s,":c",$_POST['contact']);
oci_bind_by_name($s,":s",$_POST['skill']);
oci_bind_by_name($s,":u",$user);
oci_execute($s);
}

$q="SELECT name,contact,email,role,skill_or_company FROM users1 WHERE email=:u";
$s=oci_parse($conn,$q);
oci_bind_by_name($s,":u",$user);
oci_execute($s);
$r=oci_fetch_assoc($s);
?>

<html>
<head>
<title>Profile</title>
<style>
body{font-family:Segoe UI;background:#d8bcff;margin:0}
.header{background:#4a1d88;color:#fff;text-align:center;padding:18px;font-size:22px}
.box{width:380px;margin:60px auto;background:#fff;padding:25px;border-radius:10px;box-shadow:0 5px 12px rgba(0,0,0,.2)}
h3{text-align:center;color:#4a1d88;margin-top:0}
input{width:100%;padding:8px;margin:6px 0 12px;border:1px solid #ccc;border-radius:5px}
button{width:100%;padding:9px;background:#6a11cb;color:#fff;border:none;border-radius:5px;cursor:pointer}
.view{margin:8px 0} span{font-weight:bold;color:#4a1d88}
</style>
</head>

<body>

<div class="header">SkillAura Profile</div>

<div class="box">
<h3>My Profile</h3>

<?php if(!isset($_GET['edit'])){ ?>

<div class="view">Name: <span><?php echo $r['NAME']; ?></span></div>
<div class="view">Email: <span><?php echo $r['EMAIL']; ?></span></div>
<div class="view">Contact: <span><?php echo $r['CONTACT']; ?></span></div>
<div class="view">Role: <span><?php echo $r['ROLE']; ?></span></div>
<div class="view">Skill/Company: <span><?php echo $r['SKILL_OR_COMPANY']; ?></span></div>

<a href="profile.php?username=<?php echo $user;?>&edit=1"><button>Edit Profile</button></a>

<?php } else { ?>

<form method="post">
<input name="name" value="<?php echo $r['NAME']; ?>">
<input name="contact" value="<?php echo $r['CONTACT']; ?>">
<input name="skill" value="<?php echo $r['SKILL_OR_COMPANY']; ?>">
<button name="save">Save</button>
</form>

<?php } ?>

</div>
</body>
</html>