<?php
session_start();
include('includes/config.php');
include('includes/checklogin.php');
check_login();
?>
<!doctype html>
<html lang="en" class="no-js">

<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
<meta name="description" content="">
<meta name="author" content="">
<meta name="theme-color" content="#3e454c">
<title>Room Details</title>

<link rel="stylesheet" href="css/font-awesome.min.css">
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
<link rel="stylesheet" href="css/bootstrap-social.css">
<link rel="stylesheet" href="css/bootstrap-select.css">
<link rel="stylesheet" href="css/fileinput.min.css">
<link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
<link rel="stylesheet" href="css/style.css">

<!-- ✅ PRINT CSS -->
<style>
@media print {

    body * {
        visibility: hidden;
    }

    #print, #print * {
        visibility: visible;
    }

    #print {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
}
</style>

</head>

<body>

<?php include('includes/header.php');?>

<div class="ts-main-content">
<?php include('includes/sidebar.php');?>

<div class="content-wrapper">
<div class="container-fluid">

<div class="row" id="print">

<div class="col-md-12">
<h2 class="page-title" style="margin-top:3%">Rooms Details</h2>

<div class="panel panel-default">
<div class="panel-heading">
All Room Details

<!-- ✅ UPDATED PRINT BUTTON -->
<span style="float:right">
<i class="fa fa-print fa-2x" 
   onclick="window.print()" 
   style="cursor:pointer" 
   title="Print the Report"></i>
</span>

</div>

<div class="panel-body">

<table class="table table-bordered" cellspacing="0" width="100%" border="1">
<tbody>

<?php	
$aid=$_SESSION['login'];
$ret="select * from registration where (emailid=? || regno=?)";
$stmt= $mysqli->prepare($ret);
$stmt->bind_param('ss',$aid,$aid);
$stmt->execute();
$res=$stmt->get_result();

while($row=$res->fetch_object()) {
?>

<tr>
<td colspan="6" style="text-align:center; color:blue"><h3>Room Related Info</h3></td>
</tr>

<tr>
<th>Registration Number :</th>
<td><?php echo $row->regno;?></td>
<th>Apply Date :</th>
<td colspan="3"><?php echo $row->postingDate;?></td>
</tr>

<tr>
<td><b>Room no :</b></td>
<td><?php echo $row->roomno;?></td>
<td><b>Seater :</b></td>
<td><?php echo $row->seater;?></td>
<td><b>Fees PM :</b></td>
<td><?php echo $fpm=$row->feespm;?></td>
</tr>

<tr>
<td><b>Food Status:</b></td>
<td>
<?php echo ($row->foodstatus==0) ? "Without Food" : "With Food"; ?>
</td>
<td><b>Stay From :</b></td>
<td><?php echo $row->stayfrom;?></td>
<td><b>Duration:</b></td>
<td><?php echo $dr=$row->duration;?> Months</td>
</tr>

<tr>
<th>Hostel Fee:</th>
<td><?php echo $hf=$dr*$fpm?></td>
<th>Food Fee:</th>
<td colspan="3">
<?php 
if($row->foodstatus==1) { 
    echo $ff=(2000*$dr);
} else { 
    echo $ff=0;
    echo "<span style='padding-left:2%; color:red;'>(Booked without food)</span>";
}
?>
</td>
</tr>

<tr>
<th>Total Fee :</th>
<th colspan="5"><?php echo $hf+$ff;?></th>
</tr>

<tr>
<td colspan="6" style="color:red"><h4>Personal Info</h4></td>
</tr>

<tr>
<td><b>Reg No. :</b></td>
<td><?php echo $row->regno;?></td>
<td><b>Full Name :</b></td>
<td><?php echo $row->firstName." ".$row->middleName." ".$row->lastName;?></td>
<td><b>Email :</b></td>
<td><?php echo $row->emailid;?></td>
</tr>

<tr>
<td><b>Contact No. :</b></td>
<td><?php echo $row->contactno;?></td>
<td><b>Gender :</b></td>
<td><?php echo $row->gender;?></td>
<td><b>Course :</b></td>
<td><?php echo $row->course;?></td>
</tr>

<tr>
<td><b>Emergency Contact No. :</b></td>
<td><?php echo $row->egycontactno;?></td>
<td><b>Guardian Name :</b></td>
<td><?php echo $row->guardianName;?></td>
<td><b>Guardian Relation :</b></td>
<td><?php echo $row->guardianRelation;?></td>
</tr>

<tr>
<td><b>Guardian Contact No. :</b></td>
<td colspan="5"><?php echo $row->guardianContactno;?></td>
</tr>

<tr>
<td colspan="6" style="color:blue"><h4>Addresses</h4></td>
</tr>

<tr>
<td><b>Correspondence Address</b></td>
<td colspan="2">
<?php echo $row->corresAddress;?><br>
<?php echo $row->corresCIty;?>, <?php echo $row->corresPincode;?><br>
<?php echo $row->corresState;?>
</td>

<td><b>Permanent Address</b></td>
<td colspan="2">
<?php echo $row->pmntAddress;?><br>
<?php echo $row->pmntCity;?>, <?php echo $row->pmntPincode;?><br>
<?php echo $row->pmnatetState;?>
</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>
</div>

</div>
</div>
</div>
</div>

<!-- Scripts -->
<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>

</body>
</html>