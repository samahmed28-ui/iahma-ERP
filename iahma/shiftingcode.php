<?php
include('authentication.php');
include('includes/db.php');
if(isset($_POST['submit']))
{
$date=mysqli_real_escape_string($conn,$_POST['date']);
$cktid =mysqli_real_escape_string($conn,$_POST['cktid']);
$old_address=mysqli_real_escape_string($conn,$_POST['address']);
$new_address=mysqli_real_escape_string($conn,$_POST['naddress']);
$city=mysqli_real_escape_string($conn,$_POST['city']);
$pincode=mysqli_real_escape_string($conn,$_POST['pincode']);
$postatus=mysqli_real_escape_string($conn,$_POST['postatus']);
$checklist=mysqli_real_escape_string($conn,$_POST['checklist']);


if(mysqli_num_rows(mysqli_query($conn,"select * from shifting where cktid='$cktid'"))>0){
		 ?><script>alert ("CKTID already present");</script><?php
	}else{
	
$sql="insert into shifting (date,cktid,old_address,new_address,city,pincode,postatus,checklist) values('$date','$cktid','$old_address','$new_address','$city','$pincode','$postatus','$checklist')";
$result=mysqli_query($conn,$sql);
		
if($result)
	{
		
		header ('location:linkstatus.php');
	}
		else{
			echo "Data not inserted";
		}
		
	}
}				 
 
				  
?>