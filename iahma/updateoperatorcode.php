<?php
include('authentication.php');
include('includes/db.php');
if(isset($_POST['submit']))
{
$operatorname=mysqli_real_escape_string($conn,$_POST['operator']);
$cktid =mysqli_real_escape_string($conn,$_POST['cktid']);
$contact=mysqli_real_escape_string($conn,$_POST['contact']);
$mrc=mysqli_real_escape_string($conn,$_POST['mrc']);
$otc=mysqli_real_escape_string($conn,$_POST['otc']);
$sdeposite=mysqli_real_escape_string($conn,$_POST['deposite']);
$ploginid=mysqli_real_escape_string($conn,$_POST['a_id']);
$lpassword=mysqli_real_escape_string($conn,$_POST['password']);
$excilationmatrix=mysqli_real_escape_string($conn,$_POST['excilation']);
	
$sql="update operato set operatorname='$operatorname',contact='$contact',mrc='$mrc',otc='$otc',sdeposite='$sdeposite',ploginid='$ploginid',lpassword='$lpassword',excilationmatrix='$excilationmatrix' where cktid='$cktid' ";
$result=mysqli_query($conn,$sql);

		

if($result)
	{
		
		header ('location:operatorstatus.php');
	}
		else{
			echo "Data not update";
		}
		
	
}				 
 
				  
?>