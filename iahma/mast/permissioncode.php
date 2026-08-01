<?php
require_once __DIR__ . '/../authentication.php';

include('includes/db.php');
if(isset($_POST['submit']))
{

$cktid =mysqli_real_escape_string($conn,$_POST['cktid']);
$contact=mysqli_real_escape_string($conn,$_POST['contact']);
$id=uniqid();
$date=mysqli_real_escape_string($conn,$_POST['date']);
$person=mysqli_real_escape_string($conn,$_POST['person']);
$status=mysqli_real_escape_string($conn,$_POST['status']);

	
$sql="insert into permission (cktid,contact,id,date,person,status) value('$cktid','$contact','$id','$date','$person','$status')";
$result=mysqli_query($conn,$sql);

if($result)
	{
		echo "Data inserted";
		sleep(3);
		header ('location:permission.php');
	}
		else{
			echo "Data not update";
		}				 
 
}				  
?>