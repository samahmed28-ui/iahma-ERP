<?php
include('authentication.php');
include('includes/db.php');
if(isset($_POST['submit']))
{
$cktid = $_POST['cktid'];
$invoiceno=$_POST['invoiceno'];
$vwgst=$_POST['vwgst'];
$invgst=$_POST['invgst'];
$tvreceive=$_POST['tvreceive'];
$tds=$_POST['tds'];
$balance=$_POST['balance'];
$rdate=$_POST['rdate'];
$ponumber=$_POST['ponumber'];
echo $sql="insert into paymentreceive (cktid,invoiceno,payment_receive,gst_receive,total_receive,tdsdeduction,balanceamount,receivingdate,pono) values('$cktid','$invoiceno','$vwgst','$invgst','$tvreceive','$tds','$balance','$rdate','$ponumber')";
$result=mysqli_query($conn,$sql);
if($result)
	{
	$sql1="update invoicerecord1 set receive_id='$vwgst' where invoiceno='$invoiceno'";
	$result2=mysqli_query($conn,$sql1);
	}
if($result2)
	{
	header ('location:paymentstatus.php');	
		
	}
	
	else{
		die(mysqli_error($conn));
	}
	
}				 
?>