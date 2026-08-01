<?php
include('authentication.php');
include('includes/db.php');
if(isset($_POST['submit']))
{
$cktid = mysqli_real_escape_string($conn,$_POST['cktid']);
$pdate=mysqli_real_escape_string($conn,$_POST['pdate']);
$pono=mysqli_real_escape_string($conn,$_POST['pono']);
$particular=mysqli_real_escape_string($conn,$_POST['particular']);
$amount=mysqli_real_escape_string($conn,$_POST['amount']);
$mode=mysqli_real_escape_string($conn,$_POST['mode']);
$image=$_FILES['image'];	
$filename=$image['name'];
$fileerror=$image['error'];
$filepath=$image['tmp_name'];

if($fileerror==0){
$destfile='upload-image/'.$filename;
//echo $destfile;
move_uploaded_file($filepath,$destfile);

if(mysqli_num_rows(mysqli_query($conn,"select * from payment1 where image='$destfile'"))>0){
		 ?><script>alert ("Image already present");</script><?php
	}else{
	$sql="insert into payment1 (cktid,pono,paymentdate,particular,amount,mode,image) values('$cktid','$pono','$pdate','$particular','$amount','$mode','$destfile')";
	 $result=mysqli_query($conn,$sql);
		if($result){
		
		header ('location:addexpensestatus.php');
	
		}
		else{
		die(myswqli_error($conn));
		}
	}
}

}				 
 
?>