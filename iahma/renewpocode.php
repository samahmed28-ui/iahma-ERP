<?PHP
include('authentication.php');
include('includes/db.php');
if(isset($_POST['submit']))
{
$oldpo=$_POST['oldpo'];
$oldidate= $_POST['olddate'];
$newidate= $_POST['newdate'];
$cktid = $_POST['cktid'];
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

$sql="insert into porecord1 (cktid,po_id,pono,podate,validityinmonth,mrcvalue,otcvalue,gst,gstvalue,company,po_receive_date,invoiceno,poimage) values('$cktid','$po_id','$ponumber','$podate','$povalidity','$mrcvalue','$otcvalue','$gst','$total','$company','$receivedate','','')";
$result=mysqli_query($conn,$sql);
if($result)
	{
	$sql="insert into porenew (cktid,po_id,idate_old,idate_new,pono_old,pono_new) values('$cktid','$po_id','$oldidate','$newidate','$oldpo','$ponumber')";
	$result1=mysqli_query($conn,$sql);
	}
if($result)
	{
	$sql="update bbtracker2 set IDate='$newidate',POStatus='$ponumber' where cktid='$cktid'";
	$result2=mysqli_query($conn,$sql);
	if($result2)
	{
	header ('location:renewalstatus.php');	
	}
	}
	else{
		die(mysqli_error($conn));
	}
}
?>