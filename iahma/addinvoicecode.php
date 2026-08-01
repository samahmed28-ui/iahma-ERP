<?php 
include('authentication.php');
include('includes/db.php');
if(isset($_POST['submit']))
{
$cktid = mysqli_real_escape_string($conn,$_POST['cktid']);
$invoiceno=mysqli_real_escape_string($conn,$_POST['invoiceno']);
$invmonth=mysqli_real_escape_string($conn,$_POST['invmonth']);
$invdate=mysqli_real_escape_string($conn,$_POST['invdate']);
$invservicecharge=mysqli_real_escape_string($conn,$_POST['invservicecharge']);
$otc=mysqli_real_escape_string($conn,$_POST['otc']);
$invgst=mysqli_real_escape_string($conn,$_POST['invgst']);
$invtotalamount=mysqli_real_escape_string($conn,$_POST['invtotalamount']);
$invoiceperiod=mysqli_real_escape_string($conn,$_POST['invoiceperiod']);
$ponumber=mysqli_real_escape_string($conn,$_POST['pono']);
$company =mysqli_real_escape_string($conn, $_POST['invvalid']);
$invsubmit=mysqli_real_escape_string($conn,$_POST['invsubmit']);
$inv_id=uniqid();

if(mysqli_num_rows(mysqli_query($conn,"select * from invoicerecord1 where invoiceno='$invoiceno'"))>0){
    ?><script>alert ("Invoice Number already present");</script><?php
}else{
$sql="insert into invoicerecord1 (inv_id,cktid,invoiceno,invmonth,invdate,invservicecharge,invotc,invgst,invtotalamount,invoiceperiod,ponumber,invvalid,invsubmit) values('$inv_id','$cktid','$invoiceno','$invmonth','$invdate','$invservicecharge','$otc','$invgst','$invtotalamount','$invoiceperiod','$ponumber','$company','$invsubmit')";
$result=mysqli_query($conn,$sql);
if($result)
	{

	$sql1="update porecord1 set invoiceno='$invoiceno',inv_id='$inv_id' where pono='$ponumber'";
	$result1=mysqli_query($conn,$sql1);
	}
if($result1)
	{
	header ('location:invoicestatus.php');	
		
	}
	
	else{
		die(mysqli_error($conn));
	}
	
}
}
?>