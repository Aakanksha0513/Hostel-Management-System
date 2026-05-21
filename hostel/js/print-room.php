<?php
include('includes/config.php');

$id = $_GET['id'];

$ret="select * from registration where id=?";
$stmt= $mysqli->prepare($ret);
$stmt->bind_param('i',$id);
$stmt->execute();
$res=$stmt->get_result();
$row=$res->fetch_object();
?>

<!DOCTYPE html>
<html>
<head>
<title>Print Room Details</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
</head>

<body onload="window.print()">

<div class="container">
<h2>Room Details</h2>
<hr>

<p><strong>Registration No:</strong> <?php echo $row->regno;?></p>
<p><strong>Room No:</strong> <?php echo $row->roomno;?></p>
<p><strong>Fees:</strong> <?php echo $row->feespm;?></p>

</div>

</body>
</html>