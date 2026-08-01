<?php
include('authentication.php');
include('includes/db.php');
if(isset($_POST['submit']))
{

$cktid =$_POST['cktid'];
$ponumber=$_POST['ponumber'];
$podate=$_POST['podate'];
$povalidity=$_POST['povalidity'];
$mrcvalue=$_POST['mrcvalue'];
$otcvalue=$_POST['otcvalue'];
$gst=$_POST['gst'];
$total=$_POST['total'];
$company = $_POST['company'];
$receivedate= $_POST['receivedate'];
$po_id=uniqid();

if(mysqli_num_rows(mysqli_query($conn,"select * from bbtracker2 where postatus='$ponumber'"))>0){
		 ?><script>alert ("PO Number already present");</script><?php
	}else{
	
$sql="insert into porecord1 (cktid,po_id,pono,podate,validityinmonth,mrcvalue,otcvalue,gst,gstvalue,company,po_receive_date,invoiceno,poimage) values('$cktid','$po_id','$ponumber','$podate','$povalidity','$mrcvalue','$otcvalue','$gst','$total','$company','$receivedate','','')";
$result=mysqli_query($conn,$sql);
if($result)
	{
	
	$sql1="update bbtracker2 set POStatus='$ponumber' where cktid='$cktid'";
	$result1=mysqli_query($conn,$sql1);
	}
if($result1)
	{	
	header ('location:postatus.php');	
	}
	else{
		die(mysqli_error($conn));
	}
	}

}				 
?>